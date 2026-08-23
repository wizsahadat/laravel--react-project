import { createContext, useCallback, useContext, useEffect, useState } from 'react';
import { api } from '../api';

const StoreContext = createContext(null);

export function StoreProvider({ children }) {
  const [cart, setCart] = useState([]);
  const [cartTotals, setCartTotals] = useState({ total: 0, delivery_fee: 50, grand_total: 0 });
  const [user, setUser] = useState(null);
  const [cartOpen, setCartOpen] = useState(false);
  const [loginOpen, setLoginOpen] = useState(false);
  const [rxOpen, setRxOpen] = useState(false);
  const [navOpen, setNavOpen] = useState(false);
  const [toast, setToast] = useState('');

  const showToast = useCallback((msg) => {
    setToast(msg);
    setTimeout(() => setToast(''), 2600);
  }, []);

  const refreshCart = useCallback(async () => {
    const data = await api.get('/api/cart');
    setCart(data.cart || []);
    setCartTotals({
      total: data.total || 0,
      delivery_fee: data.delivery_fee ?? 50,
      grand_total: data.grand_total || 0,
    });
  }, []);

  const refreshUser = useCallback(async () => {
    const data = await api.get('/api/me');
    setUser(data.authenticated ? data.user : null);
  }, []);

  useEffect(() => {
    refreshCart();
    refreshUser();
  }, [refreshCart, refreshUser]);

  const addToCart = useCallback(async (medicineId, qty = 1) => {
    const data = await api.post('/api/cart/add', { medicine_id: medicineId, qty });
    if (data.success) {
      setCart(data.cart || []);
      showToast(data.msg || 'কার্টে যোগ হয়েছে');
      refreshCart();
    } else {
      showToast(data.msg || 'কিছু ভুল হয়েছে');
    }
    return data;
  }, [refreshCart, showToast]);

  const updateCartQty = useCallback(async (medicineId, qty) => {
    const data = await api.post('/api/cart/update', { medicine_id: medicineId, qty });
    if (data.success) {
      setCart(data.cart || []);
      refreshCart();
    }
  }, [refreshCart]);

  const removeFromCart = useCallback(async (medicineId) => {
    const data = await api.post('/api/cart/remove', { medicine_id: medicineId });
    if (data.success) {
      setCart(data.cart || []);
      refreshCart();
    }
  }, [refreshCart]);

  const cartCount = cart.reduce((sum, item) => sum + item.qty, 0);

  const value = {
    cart, cartCount, cartTotals, refreshCart,
    addToCart, updateCartQty, removeFromCart,
    user, setUser, refreshUser,
    cartOpen, setCartOpen,
    loginOpen, setLoginOpen,
    rxOpen, setRxOpen,
    navOpen, setNavOpen,
    toast, showToast,
  };

  return <StoreContext.Provider value={value}>{children}</StoreContext.Provider>;
}

export function useStore() {
  const ctx = useContext(StoreContext);
  if (!ctx) throw new Error('useStore must be used inside <StoreProvider>');
  return ctx;
}
