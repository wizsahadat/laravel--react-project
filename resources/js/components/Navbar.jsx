import { NavLink, useNavigate } from 'react-router-dom';
import { useEffect, useState } from 'react';
import { useStore } from '../context/StoreContext';
import { api } from '../api';

const staticMenuPanels = [
  {
    id: 'products',
    title: 'FEATURED PRODUCTS',
    bgImage: 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=800&q=80',
    items: [
      { name: 'Antibiotics & Anti-Infectives', location: 'Essential Care', link: '/products' },
      { name: 'Vitamins & Supplements', location: 'Daily Vitality', link: '/products' },
      { name: 'Diabetes & BP Care', location: 'Chronic Management', link: '/products' },
      { name: 'First Aid & Surgical Supplies', location: 'Emergency Ready', link: '/products' },
    ]
  },
  {
    id: 'rx',
    title: 'QUICK RX & SERVICES',
    bgImage: 'https://images.unsplash.com/photo-1586773860418-d37222d8fce3?auto=format&fit=crop&w=800&q=80',
    items: [
      { name: 'Upload Online Prescription', location: 'Instant Order', action: 'rx' },
      { name: 'View Cart Items', location: 'Check Your Selection', action: 'cart' },
      { name: 'Express Delivery Coverage', location: 'Dhaka Citywide', link: '/about' },
      { name: 'Emergency Helplines', location: '24/7 Support', link: '/contact' },
    ]
  }
];

export default function Navbar() {
  const {
    cartCount, setCartOpen, setLoginOpen, setRxOpen,
    navOpen, setNavOpen, user, setUser, showToast,
  } = useStore();
  const [q, setQ] = useState('');
  const [activePanelId, setActivePanelId] = useState(null);
  const [categories, setCategories] = useState([]);
  const navigate = useNavigate();

  useEffect(() => {
    api.get('/api/categories').then((data) => setCategories(data.categories || [])).catch(() => {});
  }, []);

  const categoriesPanel = {
    id: 'categories',
    title: 'CATEGORIES',
    bgImage: 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=800&q=80',
    items: categories.length
      ? categories.map((cat) => ({
          name: cat.name,
          location: `${cat.medicine_count} medicine${cat.medicine_count === 1 ? '' : 's'}`,
          link: `/products?category=${cat.category_id}`,
        }))
      : [{ name: 'লোড হচ্ছে...', location: '', link: '/categories' }],
  };

  const menuPanels = [categoriesPanel, ...staticMenuPanels];

  useEffect(() => {
    document.body.style.overflow = navOpen ? 'hidden' : '';
    if (!navOpen) {
      setActivePanelId(null);
    }
  }, [navOpen]);

  const submitSearch = (e) => {
    e.preventDefault();
    navigate(q ? `/products?q=${encodeURIComponent(q)}` : '/products');
  };

  const logout = async () => {
    try {
      await api.post('/api/logout');
      setUser(null);
      setNavOpen(false);
      showToast('Logout সফল হয়েছে');
    } catch (error) {
      console.error(error);
    }
  };

  const handleItemClick = (item) => {
    setNavOpen(false);
    if (item.action === 'rx') setRxOpen(true);
    else if (item.action === 'cart') setCartOpen(true);
    else if (item.link) navigate(item.link);
  };

  const togglePanel = (id) => {
    setActivePanelId(activePanelId === id ? null : id);
  };

  return (
    <>
      {/* Top Header */}
      <nav className="sticky top-0 z-40 bg-white/95 backdrop-blur-lg border-b border-emerald-100 shadow-sm">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 h-[72px] flex items-center justify-between gap-4">
          
          {/* Logo */}
          <NavLink to="/" className="flex items-center gap-2.5 shrink-0">
            <div className="w-10 h-10 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 flex items-center justify-center text-xl shadow-md shadow-emerald-200">🌿</div>
            <div className="text-left leading-none">
              <div className="font-extrabold text-lg bg-gradient-to-r from-emerald-600 to-teal-700 bg-clip-text text-transparent">MediCare</div>
              <div className="text-[0.6rem] text-gray-400 tracking-widest font-semibold -mt-0.5">FOR BETTER HEALTH</div>
            </div>
          </NavLink>

          {/* Search Bar */}
          <form onSubmit={submitSearch} className="flex-1 max-w-lg hidden md:block">
            <div className="flex items-center gap-2 bg-gray-50 border-2 border-emerald-100 focus-within:border-emerald-500 rounded-full px-4">
              <span>🔍</span>
              <input
                type="text" value={q} onChange={(e) => setQ(e.target.value)}
                placeholder="Generic name বা Brand নাম লিখুন..."
                className="flex-1 border-none outline-none bg-transparent py-2.5 text-sm text-gray-800 placeholder:text-gray-400"
              />
            </div>
          </form>

          {/* Actions & Hamburger Toggle */}
          <div className="flex items-center gap-2 sm:gap-3 shrink-0">
            <a
              href="/ai"
              className="flex items-center gap-1.5 px-3.5 py-2 rounded-xl font-bold text-sm text-emerald-700 bg-emerald-50 border-2 border-emerald-200 shrink-0 hover:bg-emerald-100 hover:-translate-y-0.5 transition-all"
            >
              ✨ <span className="hidden sm:inline">AI Assistant</span>
            </a>

            <button
              onClick={() => setRxOpen(true)}
              className="flex items-center gap-1.5 px-3.5 py-2 rounded-xl font-bold text-sm text-white shrink-0 hover:-translate-y-0.5 transition-transform"
              style={{ background: 'linear-gradient(135deg,#6366f1,#4f46e5)', boxShadow: '0 4px 12px rgba(99,102,241,0.35)' }}
            >
              📷 <span className="hidden sm:inline">Rx পাঠান</span>
            </button>

            <button onClick={() => setCartOpen(true)} className="relative bg-gradient-to-r from-emerald-500 to-teal-600 rounded-xl px-4 py-2.5 flex items-center gap-2 font-bold text-sm text-white shadow-md shadow-emerald-200 hover:-translate-y-0.5 transition-transform">
              🛒
              {cartCount > 0 && (
                <span className="bg-rose-500 rounded-full w-5 h-5 flex items-center justify-center text-[0.7rem] font-extrabold">{cartCount}</span>
              )}
              <span className="hidden sm:inline">Cart</span>
            </button>

            <button
              onClick={() => setNavOpen(!navOpen)}
              aria-label="Toggle menu"
              className="w-10 h-10 rounded-xl border-2 border-emerald-100 flex flex-col items-center justify-center gap-[5px] hover:bg-gray-50 z-50 relative"
            >
              <span className={`block w-5 h-[2px] bg-slate-800 rounded transition-transform ${navOpen ? 'rotate-45 translate-y-[7px]' : ''}`}></span>
              <span className={`block w-5 h-[2px] bg-slate-800 rounded transition-opacity ${navOpen ? 'opacity-0' : ''}`}></span>
              <span className={`block w-5 h-[2px] bg-slate-800 rounded transition-transform ${navOpen ? '-rotate-45 -translate-y-[7px]' : ''}`}></span>
            </button>
          </div>
        </div>
      </nav>

      {/* FULL-SCREEN OVERLAY SLIDING FROM RIGHT TO LEFT (Biswas Builders Style) */}
      <div 
        className={`fixed inset-0 top-[72px] z-50 bg-slate-950/90 flex transition-transform duration-500 ease-in-out overflow-hidden ${
          navOpen ? 'translate-x-0' : 'translate-x-full'
        }`}
      >
        {/* LEFT 3 COLUMNS SECTION (Biswas Builders Accordion Slide Style) */}
        <div className="hidden md:flex flex-1 h-full border-r border-white/10">
          {menuPanels.map((panel) => {
            const isOpen = activePanelId === panel.id;

            return (
              <div
                key={panel.id}
                className={`relative h-full transition-all duration-500 ease-in-out border-r border-gray-300/20 flex flex-col justify-between overflow-hidden ${
                  isOpen ? 'flex-[2.5] bg-white text-slate-900 shadow-2xl' : 'flex-1 bg-slate-900/90 text-white hover:bg-slate-800/90'
                }`}
              >
                {/* Background Image for collapsed dark panels */}
                {!isOpen && (
                  <div 
                    className="absolute inset-0 bg-cover bg-center opacity-30 pointer-events-none transition-opacity duration-500"
                    style={{ backgroundImage: `url(${panel.bgImage})` }}
                  />
                )}

                {/* Header Title & Expand Toggle Button */}
                <div className="relative z-10 p-8 flex items-center justify-between gap-4">
                  <h2 className={`font-black text-xl md:text-2xl tracking-wider uppercase transition-colors ${
                    isOpen ? 'text-orange-600' : 'text-white'
                  }`}>
                    {panel.title}
                  </h2>

                  <button
                    onClick={() => togglePanel(panel.id)}
                    className={`w-11 h-11 rounded-full flex items-center justify-center text-xl font-bold transition-all shadow-md shrink-0 ${
                      isOpen 
                        ? 'bg-gray-200 text-gray-700 hover:bg-rose-500 hover:text-white rotate-45' 
                        : 'bg-white/20 text-white hover:bg-emerald-500 hover:text-white'
                    }`}
                  >
                    +
                  </button>
                </div>

                {/* Sliding Content List (Appears in White Style when (+) is clicked) */}
                <div className={`relative z-10 px-8 flex-1 transition-all duration-500 overflow-y-auto ${
                  isOpen ? 'opacity-100 max-h-[80vh] py-4' : 'opacity-0 max-h-0 py-0 overflow-hidden'
                }`}>
                  <ul className="space-y-4">
                    {panel.items.map((item, idx) => (
                      <li key={idx} className="border-b border-gray-100 pb-3 last:border-none">
                        <button
                          onClick={() => handleItemClick(item)}
                          className="w-full text-left group flex flex-col"
                        >
                          <span className="font-bold text-base md:text-lg text-slate-800 group-hover:text-orange-600 transition-colors">
                            {item.name}
                          </span>
                          <span className="text-xs text-gray-400 mt-0.5">
                            {item.location}
                          </span>
                        </button>
                      </li>
                    ))}
                  </ul>
                </div>

                {/* Panel Footer Accent */}
                <div className={`relative z-10 p-8 text-xs font-semibold tracking-widest uppercase border-t ${
                  isOpen ? 'border-gray-200 text-gray-400' : 'border-white/10 text-gray-500'
                }`}>
                  {isOpen ? 'Click (+) or another column to switch' : 'Click (+) to View List'}
                </div>
              </div>
            );
          })}
        </div>

        {/* RIGHT SIDEBAR MENU */}
        <aside className="w-full md:w-[320px] lg:w-[360px] h-full bg-[#161828] p-6 flex flex-col justify-between shrink-0 overflow-y-auto border-l border-white/10 shadow-2xl">
          <div>
            <div className="flex items-center gap-2.5 pb-6 border-b border-white/10 mb-6">
              <div className="w-9 h-9 rounded-lg bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-lg">🌿</div>
              <span className="font-extrabold text-white text-lg">MediCare Menu</span>
            </div>

            {user && (
              <div className="mb-6 bg-white/5 border border-white/10 rounded-xl p-4">
                <div className="text-white font-bold text-sm">👤 {user.name}</div>
                <div className="text-white/50 text-xs mt-0.5">{user.email}</div>
              </div>
            )}

            {/* Navigation Links */}
            <nav className="space-y-2">
              <NavLink 
                to="/" onClick={() => setNavOpen(false)} 
                className={({isActive}) => `flex items-center gap-3 px-4 py-3 rounded-xl font-bold transition-all ${isActive ? 'bg-emerald-500/20 text-emerald-400' : 'text-gray-300 hover:bg-white/5 hover:text-white'}`}
              >
                🏠 Home
              </NavLink>

              <NavLink 
                to="/products" onClick={() => setNavOpen(false)} 
                className={({isActive}) => `flex items-center gap-3 px-4 py-3 rounded-xl font-bold transition-all ${isActive ? 'bg-emerald-500/20 text-emerald-400' : 'text-gray-300 hover:bg-white/5 hover:text-white'}`}
              >
                💊 Products
              </NavLink>

              <NavLink 
                to="/categories" onClick={() => setNavOpen(false)} 
                className={({isActive}) => `flex items-center gap-3 px-4 py-3 rounded-xl font-bold transition-all ${isActive ? 'bg-emerald-500/20 text-emerald-400' : 'text-gray-300 hover:bg-white/5 hover:text-white'}`}
              >
                📋 Categories
              </NavLink>

              <a
                href="/ai" onClick={() => setNavOpen(false)}
                className="flex items-center gap-3 px-4 py-3 rounded-xl font-bold text-gray-300 hover:bg-white/5 hover:text-white transition-all"
              >
                ✨ AI Assistant
              </a>

              <button 
                onClick={() => { setNavOpen(false); setRxOpen(true); }}
                className="w-full flex items-center gap-3 px-4 py-3 rounded-xl font-bold text-gray-300 hover:bg-white/5 hover:text-white text-left transition-all"
              >
                📷 Upload Rx
              </button>

              <NavLink 
                to="/about" onClick={() => setNavOpen(false)} 
                className="flex items-center gap-3 px-4 py-3 rounded-xl font-bold text-gray-300 hover:bg-white/5 hover:text-white transition-all"
              >
                ℹ️ About Us
              </NavLink>

              <NavLink 
                to="/contact" onClick={() => setNavOpen(false)} 
                className="flex items-center gap-3 px-4 py-3 rounded-xl font-bold text-gray-300 hover:bg-white/5 hover:text-white transition-all"
              >
                📞 Contact
              </NavLink>
            </nav>
          </div>

          {/* Footer Action Button */}
          <div className="pt-6 border-t border-white/10 mt-auto">
            {user ? (
              <button onClick={logout} className="w-full py-3 rounded-xl border border-white/20 text-white font-bold text-sm hover:bg-white/10 transition-colors">
                Logout
              </button>
            ) : (
              <button onClick={() => { setNavOpen(false); setLoginOpen(true); }} className="w-full py-3 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white font-bold text-sm shadow-lg shadow-emerald-900/40">
                Login / Register
              </button>
            )}
          </div>
        </aside>
      </div>
    </>
  );
}