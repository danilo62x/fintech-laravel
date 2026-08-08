import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import i18n, { LANGUAGES } from './i18n.js';
import './pwa.js';

window.Alpine = Alpine;
Alpine.plugin(collapse);

// ─── localStorage helpers (mirror zustand persist) ──────────────────────────
function load(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    const parsed = JSON.parse(raw);
    // zustand persist wraps state in { state, version }
    return parsed && parsed.state ? parsed.state : parsed;
  } catch (_) {
    return fallback;
  }
}
function save(key, state) {
  try {
    localStorage.setItem(key, JSON.stringify({ state, version: 0 }));
  } catch (_) {}
}

const FIN = window.FIN || {};

// ─── Formatting — ported from fintech/react src/lib/format.ts ────────────────
const LOCALE_MAP = { 'pt-BR': 'pt-BR', en: 'en-US', es: 'es-ES' };
const FIAT_BY_LANG = { 'pt-BR': 'BRL', en: 'USD', es: 'EUR' };
const CRYPTO = ['BTC', 'ETH', 'SOL', 'USDT'];

function isCrypto(currency) {
  return CRYPTO.includes(currency);
}
function formatCurrency(value, lang = 'pt-BR', currency) {
  const locale = LOCALE_MAP[lang] || 'pt-BR';
  const cur = currency || FIAT_BY_LANG[lang] || 'BRL';
  return new Intl.NumberFormat(locale, {
    style: 'currency',
    currency: cur,
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  }).format(value);
}
function formatCrypto(value, symbol, lang = 'pt-BR') {
  const locale = LOCALE_MAP[lang] || 'pt-BR';
  const digits = symbol === 'USDT' ? 2 : symbol === 'SOL' ? 3 : symbol === 'ETH' ? 4 : 6;
  const n = new Intl.NumberFormat(locale, { minimumFractionDigits: 2, maximumFractionDigits: digits }).format(value);
  return `${n} ${symbol}`;
}
function formatAmount(value, currency, lang = 'pt-BR') {
  if (isCrypto(currency)) return formatCrypto(value, currency, lang);
  return formatCurrency(value, lang, currency);
}
function formatSigned(value, currency, lang = 'pt-BR') {
  const sign = value > 0 ? '+ ' : value < 0 ? '− ' : '';
  return sign + formatAmount(Math.abs(value), currency, lang);
}
function formatPercent(value, lang = 'pt-BR') {
  const locale = LOCALE_MAP[lang] || 'pt-BR';
  const sign = value > 0 ? '+' : value < 0 ? '−' : '';
  const n = new Intl.NumberFormat(locale, { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(Math.abs(value));
  return `${sign}${n}%`;
}
function deltaColor(value) {
  if (value > 0) return 'text-success-600 dark:text-success-500';
  if (value < 0) return 'text-error-600 dark:text-error-500';
  return 'text-muted';
}
function formatCompact(value, lang = 'pt-BR') {
  const locale = LOCALE_MAP[lang] || 'pt-BR';
  return new Intl.NumberFormat(locale, { notation: 'compact', maximumFractionDigits: 2 }).format(value);
}
function formatDate(iso, lang = 'pt-BR') {
  const locale = LOCALE_MAP[lang] || 'pt-BR';
  return new Intl.DateTimeFormat(locale, { dateStyle: 'medium' }).format(new Date(iso));
}
function formatDateTime(iso, lang = 'pt-BR') {
  const locale = LOCALE_MAP[lang] || 'pt-BR';
  return new Intl.DateTimeFormat(locale, { dateStyle: 'medium', timeStyle: 'short' }).format(new Date(iso));
}
function maskTail(value, visible = 4) {
  return `•••• ${String(value).slice(-visible)}`;
}

// ─── i18n magics ─────────────────────────────────────────────────────────────
// Touch the reactive `ui.lang` inside each magic so x-text/x-bind re-run when
// the language changes (keeps the whole UI reactive to language switching).
const touchLang = () => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
};
Alpine.magic('t', () => (key, params) => {
  touchLang();
  return i18n.t(key, params);
});
Alpine.magic('tArray', () => (key) => {
  touchLang();
  return i18n.tArray(key);
});
Alpine.magic('lang', () => {
  touchLang();
  return i18n.lang;
});
Alpine.magic('currency', () => (value, currency) => {
  touchLang();
  return formatCurrency(value, i18n.lang, currency);
});
Alpine.magic('amount', () => (value, currency) => {
  touchLang();
  return formatAmount(value, currency, i18n.lang);
});
Alpine.magic('signed', () => (value, currency) => {
  touchLang();
  return formatSigned(value, currency, i18n.lang);
});
Alpine.magic('percent', () => (value) => {
  touchLang();
  return formatPercent(value, i18n.lang);
});
Alpine.magic('compact', () => (value) => {
  touchLang();
  return formatCompact(value, i18n.lang);
});
Alpine.magic('date', () => (iso) => {
  touchLang();
  return formatDate(iso, i18n.lang);
});
Alpine.magic('datetime', () => (iso) => {
  touchLang();
  return formatDateTime(iso, i18n.lang);
});

// ─── UI store — key: fin-ui (theme, lang, sidebar, balanceHidden, toasts) ────
let toastId = 0;
const savedUi = load('fin-ui', {});
Alpine.store('ui', {
  darkMode: savedUi.darkMode ?? false,
  sidebarCollapsed: savedUi.sidebarCollapsed ?? false,
  sidebarMobileOpen: false,
  balanceHidden: savedUi.balanceHidden ?? false,
  toasts: [],
  cookiesAccepted: savedUi.cookiesAccepted ?? false,
  showCookieBanner: false,
  lang: i18n.lang,

  init() {
    this.applyTheme();
    Alpine.effect(() => {
      this.darkMode;
      this.applyTheme();
      save('fin-ui', {
        darkMode: this.darkMode,
        sidebarCollapsed: this.sidebarCollapsed,
        balanceHidden: this.balanceHidden,
        cookiesAccepted: this.cookiesAccepted,
      });
    });
    document.addEventListener('i18n:changed', (e) => {
      this.lang = e.detail.lang;
    });
    if (!this.cookiesAccepted) {
      setTimeout(() => this.openCookieBanner(), 800);
    }
  },
  applyTheme() {
    const root = document.documentElement;
    if (this.darkMode) root.classList.add('dark');
    else root.classList.remove('dark');
  },
  toggleDarkMode() {
    this.darkMode = !this.darkMode;
  },
  setDarkMode(v) {
    this.darkMode = v;
  },
  toggleSidebar() {
    this.sidebarCollapsed = !this.sidebarCollapsed;
  },
  toggleSidebarMobile(v) {
    this.sidebarMobileOpen = v !== undefined ? v : !this.sidebarMobileOpen;
  },
  toggleBalanceHidden() {
    this.balanceHidden = !this.balanceHidden;
  },
  setLang(lang) {
    i18n.setLang(lang);
    this.lang = lang;
  },
  get languages() {
    return LANGUAGES;
  },
  get currentLanguage() {
    return LANGUAGES.find((l) => l.code === this.lang) || LANGUAGES[0];
  },

  notify(message, type = 'info', duration = 4000) {
    const id = ++toastId;
    this.toasts.push({ id, message, type, duration });
    setTimeout(() => this.dismissToast(id), duration);
  },
  notifySuccess(m) {
    this.notify(m, 'success');
  },
  notifyError(m) {
    this.notify(m, 'error');
  },
  notifyWarning(m) {
    this.notify(m, 'warning');
  },
  dismissToast(id) {
    const i = this.toasts.findIndex((t) => t.id === id);
    if (i !== -1) this.toasts.splice(i, 1);
  },
  acceptCookies() {
    this.cookiesAccepted = true;
    this.showCookieBanner = false;
  },
  declineCookies() {
    this.cookiesAccepted = false;
    this.showCookieBanner = false;
  },
  openCookieBanner() {
    this.showCookieBanner = true;
  },
  closeCookieBanner() {
    this.showCookieBanner = false;
  },
});

// ─── Auth store — key: fin-auth (demo cliente@banco.com / demo123) ───────────
Alpine.store('auth', {
  user: load('fin-auth', { user: null }).user ?? null,

  init() {
    if (FIN.user && !this.user) {
      this.user = FIN.user;
    }
    Alpine.effect(() => {
      this.user;
      save('fin-auth', { user: this.user });
    });
  },
  get isAuthenticated() {
    return this.user !== null;
  },
  setUser(user) {
    this.user = user;
  },
  logout() {
    this.user = null;
  },
  updateProfile(patch) {
    if (!this.user) return;
    this.user = { ...this.user, ...patch };
  },
});

// ─── Bank store — key: fin-bank ──────────────────────────────────────────────
// Mirrors fintech/react stores/bank.ts: accounts/cards/transactions/
// beneficiaries + deposit/withdraw/toggleCardLock/createVirtualCard/
// addTransaction + transfer draft + confirmTransfer.
let seq = 0;
const nowIso = () => new Date().toISOString();
const nextId = (p) => `${p}-${Date.now()}-${++seq}`;
const METHOD_BY_TYPE = { pix: 'pix', ted: 'ted', boleto: 'boleto', crypto: 'crypto' };
const emptyDraft = (fromAccountId) => ({
  step: 0,
  type: null,
  beneficiaryId: null,
  manualKey: '',
  fromAccountId,
  amount: 0,
  description: '',
  asset: null,
});

const savedBank = load('fin-bank', {});
Alpine.store('bank', {
  accounts: savedBank.accounts ?? (FIN.accounts || []),
  cards: savedBank.cards ?? (FIN.cards || []),
  transactions: savedBank.transactions ?? (FIN.transactions || []),
  beneficiaries: savedBank.beneficiaries ?? (FIN.beneficiaries || []),
  draft: savedBank.draft ?? emptyDraft('acc-checking'),
  lastReceiptId: savedBank.lastReceiptId ?? null,

  init() {
    Alpine.effect(() => {
      this.transactions.length;
      this.cards.length;
      this.accounts.reduce((s, a) => s + a.balance, 0);
      JSON.stringify(this.draft);
      this.lastReceiptId;
      save('fin-bank', {
        accounts: this.accounts,
        cards: this.cards,
        transactions: this.transactions,
        beneficiaries: this.beneficiaries,
        draft: this.draft,
        lastReceiptId: this.lastReceiptId,
      });
    });
  },

  getAccount(id) {
    return this.accounts.find((a) => a.id === id);
  },
  getCard(id) {
    return this.cards.find((c) => c.id === id);
  },
  getBeneficiary(id) {
    return this.beneficiaries.find((b) => b.id === id);
  },

  addTransaction(t) {
    const transaction = { ...t, id: nextId('tx') };
    this.transactions.unshift(transaction);
    return transaction;
  },

  deposit(accountId, amount, description = 'Depósito') {
    if (amount <= 0) return;
    const acc = this.getAccount(accountId);
    if (!acc) return;
    acc.balance += amount;
    this.addTransaction({
      description,
      category: 'income',
      amount,
      currency: acc.currency,
      date: nowIso(),
      status: 'completed',
      method: 'ted',
      accountId,
      counterparty: 'Depósito',
    });
  },

  withdraw(accountId, amount, description = 'Saque') {
    const acc = this.getAccount(accountId);
    if (!acc || amount <= 0 || amount > acc.balance) return false;
    acc.balance -= amount;
    this.addTransaction({
      description,
      category: 'transfer',
      amount: -amount,
      currency: acc.currency,
      date: nowIso(),
      status: 'completed',
      method: 'ted',
      accountId,
      counterparty: 'Saque',
    });
    return true;
  },

  toggleCardLock(cardId) {
    const c = this.getCard(cardId);
    if (c) c.status = c.status === 'active' ? 'locked' : 'active';
  },

  createVirtualCard(accountId) {
    const last4 = String(Math.floor(1000 + Math.random() * 9000));
    const card = {
      id: nextId('card'),
      kind: 'virtual',
      brand: 'mastercard',
      holder: 'CLIENTE BANCO',
      last4,
      expiry: '12/30',
      limit: 3000,
      invoice: 0,
      status: 'active',
      gradient: 'from-indigo-600 via-purple-600 to-fuchsia-600',
      accountId,
    };
    this.cards.push(card);
    return card;
  },

  addBeneficiary(b) {
    const beneficiary = { ...b, id: nextId('ben') };
    this.beneficiaries.unshift(beneficiary);
    return beneficiary;
  },

  setDraft(patch) {
    this.draft = { ...this.draft, ...patch };
  },
  resetDraft() {
    this.draft = emptyDraft(this.draft.fromAccountId);
    this.lastReceiptId = null;
  },

  confirmTransfer() {
    const d = this.draft;
    if (!d.type || d.amount <= 0) return null;
    const acc = this.getAccount(d.fromAccountId);
    if (!acc) return null;

    const beneficiary = this.getBeneficiary(d.beneficiaryId);
    const counterparty = (beneficiary && beneficiary.name) || d.manualKey || 'Destinatário';
    const category = d.type === 'crypto' ? 'crypto' : 'transfer';

    acc.balance -= d.amount;

    const transaction = this.addTransaction({
      description: d.description || `${d.type.toUpperCase()} para ${counterparty}`,
      category,
      amount: -d.amount,
      currency: acc.currency,
      date: nowIso(),
      status: 'completed',
      method: METHOD_BY_TYPE[d.type],
      accountId: d.fromAccountId,
      counterparty,
    });

    this.lastReceiptId = transaction.id;
    return transaction;
  },
});

// ─── Invest store — key: fin-invest ──────────────────────────────────────────
// Mirrors fintech/react stores/invest.ts: holdings/market + buy/sell.
let investSeq = 0;
const savedInvest = load('fin-invest', {});
Alpine.store('invest', {
  holdings: savedInvest.holdings ?? (FIN.holdings || []),
  market: FIN.market || [],

  init() {
    Alpine.effect(() => {
      this.holdings.reduce((s, h) => s + h.quantity, 0);
      this.holdings.length;
      save('fin-invest', { holdings: this.holdings });
    });
  },

  getHolding(id) {
    return this.holdings.find((h) => h.id === id);
  },
  getMarket(id) {
    return this.market.find((m) => m.id === id);
  },

  buy(marketId, amountBrl) {
    const asset = this.getMarket(marketId);
    if (!asset || amountBrl <= 0) return false;
    const qty = amountBrl / asset.price;
    const existing = this.holdings.find((h) => h.symbol === asset.symbol);
    if (existing) {
      const totalCost = existing.quantity * existing.avgPrice + amountBrl;
      const totalQty = existing.quantity + qty;
      existing.quantity = totalQty;
      existing.avgPrice = totalCost / totalQty;
      existing.price = asset.price;
    } else {
      this.holdings.push({
        id: `h-${asset.symbol.toLowerCase()}-${++investSeq}`,
        symbol: asset.symbol,
        name: asset.name,
        assetClass: 'crypto',
        quantity: qty,
        avgPrice: asset.price,
        price: asset.price,
        change24h: asset.change24h,
      });
    }
    return true;
  },

  sell(holdingId, quantity) {
    const h = this.getHolding(holdingId);
    if (!h || quantity <= 0 || quantity > h.quantity) return false;
    const remaining = h.quantity - quantity;
    if (remaining <= 0.0000001) {
      this.holdings = this.holdings.filter((x) => x.id !== holdingId);
    } else {
      h.quantity = remaining;
    }
    return true;
  },
});

// ─── Shared helpers exposed to x-data components ─────────────────────────────
// Ported from fintech/react src/data/query.ts.
const EMPTY_TX_FILTERS = {
  query: '',
  period: 'all',
  category: '',
  accountId: '',
  method: '',
  status: '',
  direction: '',
};

function withinPeriod(iso, period) {
  if (period === 'all') return true;
  const days = period === '7d' ? 7 : period === '30d' ? 30 : 90;
  const cutoff = Date.now() - days * 86400000;
  return new Date(iso).getTime() >= cutoff;
}
function filterTransactions(list, f) {
  const q = (f.query || '').trim().toLowerCase();
  return list.filter((t) => {
    if (q && !(t.description.toLowerCase().includes(q) || t.counterparty.toLowerCase().includes(q))) return false;
    if (!withinPeriod(t.date, f.period)) return false;
    if (f.category && t.category !== f.category) return false;
    if (f.accountId && t.accountId !== f.accountId) return false;
    if (f.method && t.method !== f.method) return false;
    if (f.status && t.status !== f.status) return false;
    if (f.direction === 'in' && t.amount <= 0) return false;
    if (f.direction === 'out' && t.amount >= 0) return false;
    return true;
  });
}
function sortByDateDesc(list) {
  return [...list].sort((a, b) => +new Date(b.date) - +new Date(a.date));
}
function paginate(list, page, pageSize) {
  const total = list.length;
  const pageCount = Math.max(1, Math.ceil(total / pageSize));
  const safePage = Math.min(Math.max(1, page), pageCount);
  const start = (safePage - 1) * pageSize;
  return { rows: list.slice(start, start + pageSize), total, page: safePage, pageCount };
}
function isSameMonth(iso) {
  const d = new Date(iso);
  const now = new Date();
  return d.getFullYear() === now.getFullYear() && d.getMonth() === now.getMonth();
}
function portfolioValue(holdings) {
  return holdings.reduce((s, h) => s + h.quantity * h.price, 0);
}
function portfolioCost(holdings) {
  return holdings.reduce((s, h) => s + h.quantity * h.avgPrice, 0);
}
function portfolioStats(holdings) {
  const value = portfolioValue(holdings);
  const cost = portfolioCost(holdings);
  const pnl = value - cost;
  return { value, cost, pnl, pnlPercent: cost === 0 ? 0 : (pnl / cost) * 100 };
}
function portfolioAllocation(holdings) {
  const total = portfolioValue(holdings);
  return holdings
    .map((h) => {
      const value = h.quantity * h.price;
      return { id: h.id, label: h.symbol, value, percent: total === 0 ? 0 : (value / total) * 100 };
    })
    .sort((a, b) => b.value - a.value);
}
function holdingValue(h) {
  return h.quantity * h.price;
}
function holdingPnlPercent(h) {
  if (h.avgPrice === 0) return 0;
  return ((h.price - h.avgPrice) / h.avgPrice) * 100;
}
function totalBalance(accounts, holdings) {
  const crypto = portfolioValue(holdings);
  return accounts.reduce((sum, a) => {
    if (a.type === 'crypto') return sum + crypto;
    if (a.currency === 'USD') return sum + a.balance * 5.42;
    return sum + a.balance;
  }, 0);
}
function monthFlow(transactions) {
  let income = 0;
  let expense = 0;
  for (const t of transactions) {
    if (t.status !== 'completed') continue;
    if (!isSameMonth(t.date)) continue;
    if (t.amount > 0) income += t.amount;
    else expense += Math.abs(t.amount);
  }
  return { income, expense, net: income - expense };
}
function spendingByCategory(transactions) {
  const map = new Map();
  for (const t of transactions) {
    if (t.status !== 'completed') continue;
    if (t.amount >= 0) continue;
    if (!isSameMonth(t.date)) continue;
    if (t.category === 'transfer' || t.category === 'investment') continue;
    map.set(t.category, (map.get(t.category) ?? 0) + Math.abs(t.amount));
  }
  return [...map.entries()].map(([category, amount]) => ({ category, amount })).sort((a, b) => b.amount - a.amount);
}
function topGainers(market, n = 3) {
  return [...market].sort((a, b) => b.change24h - a.change24h).slice(0, n);
}
function topLosers(market, n = 3) {
  return [...market].sort((a, b) => a.change24h - b.change24h).slice(0, n);
}

// Mirror fintech/react components/fin/CategoryIcon.tsx (icon + tone per category).
const CATEGORY_ICONS = {
  income: 'arrow-down-left',
  transfer: 'send',
  food: 'coffee',
  shopping: 'shopping-bag',
  transport: 'car',
  housing: 'home',
  health: 'heart',
  leisure: 'bolt',
  investment: 'trending-up',
  crypto: 'bitcoin',
  bills: 'file-invoice',
};
const CATEGORY_TONE = {
  income: 'bg-success-50 text-success-600 dark:bg-success-500/15',
  transfer: 'bg-brand-50 text-brand-600 dark:bg-brand-500/15',
  food: 'bg-warning-50 text-warning-600 dark:bg-warning-500/15',
  shopping: 'bg-blue-light-50 text-blue-light-600 dark:bg-blue-light-500/15',
  transport: 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300',
  housing: 'bg-brand-50 text-brand-600 dark:bg-brand-500/15',
  health: 'bg-error-50 text-error-600 dark:bg-error-500/15',
  leisure: 'bg-warning-50 text-warning-600 dark:bg-warning-500/15',
  investment: 'bg-success-50 text-success-600 dark:bg-success-500/15',
  crypto: 'bg-warning-50 text-warning-600 dark:bg-warning-500/15',
  bills: 'bg-blue-light-50 text-blue-light-600 dark:bg-blue-light-500/15',
};
const STATUS_PILL = {
  completed: { color: 'success', icon: 'check' },
  pending: { color: 'warning', icon: 'clock' },
  failed: { color: 'error', icon: 'x' },
};
const ACCOUNT_TYPE_ICON = { checking: 'bank', savings: 'coins', crypto: 'bitcoin' };

// Inline SVG icon strings for icons rendered dynamically from data (category /
// account / status / brand). Mirrors the relevant entries in components/icon.blade.php.
const ICON_PATHS = {
  'arrow-down-left': '<line x1="17" y1="7" x2="7" y2="17"/><polyline points="17 17 7 17 7 7"/>',
  'arrow-up-right': '<line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/>',
  send: '<line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>',
  coffee: '<path d="M4 8h13v5a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4z"/><path d="M17 9h2a2 2 0 0 1 0 4h-2"/><line x1="6" y1="2" x2="6" y2="4"/><line x1="10" y1="2" x2="10" y2="4"/><line x1="14" y1="2" x2="14" y2="4"/>',
  'shopping-bag': '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>',
  car: '<path d="M5 13l1.5-4.5A2 2 0 0 1 8.4 7h7.2a2 2 0 0 1 1.9 1.5L19 13"/><path d="M3 13h18v4a1 1 0 0 1-1 1h-1a1 1 0 0 1-1-1v-1H6v1a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/><circle cx="7" cy="16" r="0.5" fill="currentColor"/><circle cx="17" cy="16" r="0.5" fill="currentColor"/>',
  home: '<path d="M3 9.5 12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
  heart: '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1 7.8 7.8 7.8-7.8 1-1a5.5 5.5 0 0 0 0-7.8z"/>',
  bolt: '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>',
  'trending-up': '<polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>',
  bitcoin: '<circle cx="12" cy="12" r="9"/><path d="M9.5 8h4a2 2 0 0 1 0 4h-4m0 0h4.3a2 2 0 0 1 0 4H9.5m0-8V6.5m0 9.5V17.5m3-11.5V8m0 8v1.5M9.5 8v8"/>',
  'file-invoice': '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="12" y2="17"/>',
  bank: '<line x1="3" y1="21" x2="21" y2="21"/><line x1="3" y1="10" x2="21" y2="10"/><polyline points="5 6 12 3 19 6"/><line x1="4" y1="10" x2="4" y2="21"/><line x1="9" y1="10" x2="9" y2="21"/><line x1="15" y1="10" x2="15" y2="21"/><line x1="20" y1="10" x2="20" y2="21"/>',
  coins: '<ellipse cx="9" cy="7" rx="6" ry="3"/><path d="M3 7v5c0 1.66 2.69 3 6 3s6-1.34 6-3V7"/><path d="M15 11.5c2.3-.3 4-1.3 4-2.5"/><path d="M9 15v3c0 1.66 2.69 3 6 3s6-1.34 6-3v-5"/>',
  check: '<polyline points="20 6 9 17 4 12"/>',
  clock: '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
  x: '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
  tag: '<path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><circle cx="7" cy="7" r="1.5" fill="currentColor"/>',
  wallet: '<path d="M3 7a2 2 0 0 1 2-2h13a1 1 0 0 1 1 1v2"/><path d="M3 7v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7a2 2 0 0 0-2-2H5a2 2 0 0 1-2-2z"/><circle cx="16.5" cy="12.5" r="1.2" fill="currentColor"/>',
  pix: '<path d="M12 3.5 8.5 7H10a2 2 0 0 1 1.4.6L12 8.2l.6-.6A2 2 0 0 1 14 7h1.5L12 3.5z"/><path d="M12 20.5 15.5 17H14a2 2 0 0 1-1.4-.6L12 15.8l-.6.6A2 2 0 0 1 10 17H8.5L12 20.5z"/><path d="M3.5 12 7 8.5V10a2 2 0 0 0 .6 1.4l.6.6-.6.6A2 2 0 0 0 7 14v1.5L3.5 12z"/><path d="M20.5 12 17 15.5V14a2 2 0 0 0-.6-1.4l-.6-.6.6-.6A2 2 0 0 0 17 10V8.5L20.5 12z"/>',
};
window.finIcon = function (name, size = 18, strokeWidth = 1.8) {
  const body = ICON_PATHS[name] || ICON_PATHS.tag;
  return `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="${strokeWidth}" stroke-linecap="round" stroke-linejoin="round" class="shrink-0">${body}</svg>`;
};

window.finHelpers = {
  EMPTY_TX_FILTERS,
  isCrypto,
  formatCurrency: (v, c) => formatCurrency(v, i18n.lang, c),
  formatCrypto: (v, s) => formatCrypto(v, s, i18n.lang),
  formatAmount: (v, c) => formatAmount(v, c, i18n.lang),
  formatSigned: (v, c) => formatSigned(v, c, i18n.lang),
  formatPercent: (v) => formatPercent(v, i18n.lang),
  formatCompact: (v) => formatCompact(v, i18n.lang),
  formatDate: (iso) => formatDate(iso, i18n.lang),
  formatDateTime: (iso) => formatDateTime(iso, i18n.lang),
  maskTail,
  deltaColor,
  categoryIcon: (c) => CATEGORY_ICONS[c] || 'tag',
  categoryTone: (c) => CATEGORY_TONE[c] || CATEGORY_TONE.transfer,
  statusPill: (s) => STATUS_PILL[s] || STATUS_PILL.completed,
  accountTypeIcon: (t) => ACCOUNT_TYPE_ICON[t] || 'bank',
  filterTransactions,
  sortByDateDesc,
  paginate,
  totalBalance,
  monthFlow,
  spendingByCategory,
  portfolioValue,
  portfolioCost,
  portfolioStats,
  portfolioAllocation,
  holdingValue,
  holdingPnlPercent,
  topGainers,
  topLosers,
  // Tiny axis-less SVG sparkline (mirrors components/fin/Sparkline.tsx visually).
  sparklineSvg(data, change, width = 96, height = 36) {
    if (!data || data.length === 0) return '';
    const color = change >= 0 ? '#12b76a' : '#f04438';
    const min = Math.min(...data);
    const max = Math.max(...data);
    const range = max - min || 1;
    const step = width / (data.length - 1);
    const pts = data.map((v, i) => `${(i * step).toFixed(1)},${(height - ((v - min) / range) * (height - 4) - 2).toFixed(1)}`);
    const line = pts.join(' ');
    const area = `0,${height} ${line} ${width},${height}`;
    const gid = 'spk' + Math.random().toString(36).slice(2, 8);
    return `<svg width="${width}" height="${height}" viewBox="0 0 ${width} ${height}" preserveAspectRatio="none">`
      + `<defs><linearGradient id="${gid}" x1="0" y1="0" x2="0" y2="1">`
      + `<stop offset="0%" stop-color="${color}" stop-opacity="0.35"/><stop offset="100%" stop-color="${color}" stop-opacity="0"/>`
      + `</linearGradient></defs>`
      + `<polygon points="${area}" fill="url(#${gid})"/>`
      + `<polyline points="${line}" fill="none" stroke="${color}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>`
      + `</svg>`;
  },
};

// ─── ApexCharts theme-aware factory (mirrors ui/ApexChart.tsx) ───────────────
// ApexCharts is loaded via CDN per chart page (@push('head')). This builds a
// merged options object with the brand palette + dark-mode foreground.
window.finChart = {
  base() {
    const dark = !!(Alpine.store('ui') && Alpine.store('ui').darkMode);
    const fg = dark ? '#98a2b3' : '#667085';
    const grid = dark ? '#1f2937' : '#e4e7ec';
    return {
      chart: { fontFamily: 'Outfit, sans-serif', foreColor: fg, toolbar: { show: false }, zoom: { enabled: false } },
      colors: ['#465fff', '#12b76a', '#f79009', '#f04438', '#0ba5ec'],
      grid: { borderColor: grid, strokeDashArray: 4 },
      tooltip: { theme: dark ? 'dark' : 'light' },
      legend: { labels: { colors: fg } },
      dataLabels: { enabled: false },
      stroke: { curve: 'smooth', width: 2 },
    };
  },
};

// Apply static DOM translations once Alpine is up (for any [data-i18n] nodes).
document.addEventListener('alpine:initialized', () => i18n.applyDom(document));

Alpine.start();
