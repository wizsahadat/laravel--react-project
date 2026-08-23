import { useState } from 'react';
import { Link } from 'react-router-dom';
import { useStore } from '../context/StoreContext';
import { api } from '../api';

const paymentMethods = [
  { id: 'cod', label: 'Cash on Delivery', bn: 'ডেলিভারিতে পরিশোধ', icon: '💵', color: '#059669' },
  { id: 'bkash', label: 'bKash', bn: 'মোবাইল পেমেন্ট', icon: '📱', color: '#e91e8c' },
  { id: 'nagad', label: 'Nagad', bn: 'মোবাইল পেমেন্ট', icon: '🔴', color: '#f97316' },
];

export default function Checkout() {
  const { cart, cartTotals, user, setLoginOpen, refreshCart } = useStore();
  const [form, setForm] = useState({ name: user?.name || '', phone: '', address: '', notes: '', payment: 'cod' });
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);
  const [success, setSuccess] = useState(null);

  const submit = async (e) => {
    e.preventDefault();
    if (!user) { setLoginOpen(true); return; }
    setError('');
    setLoading(true);
    try {
      const data = await api.post('/api/checkout', form);
      if (data.success) {
        setSuccess(data);
        refreshCart();
      } else {
        setError(data.msg || 'অর্ডার দেওয়া যায়নি। আবার চেষ্টা করুন।');
      }
    } catch {
      setError('⚠️ Server connection error। আবার চেষ্টা করুন।');
    }
    setLoading(false);
  };

  if (success) {
    return (
      <div className="min-h-[80vh] flex items-center justify-center px-4 py-8">
        <div className="text-center max-w-md">
          <div className="w-24 h-24 rounded-full gradient-brand flex items-center justify-center text-5xl mx-auto mb-6" style={{ boxShadow: '0 12px 32px rgba(13,159,110,0.4)' }}>✅</div>
          <h2 className="font-syne font-extrabold text-2xl mb-2">অর্ডার সফল!</h2>
          <div className="bg-emerald-light border border-emerald/30 rounded-2xl px-5 py-4 mb-6">
            <div className="font-syne font-extrabold text-lg text-emerald-dark">অর্ডার #{success.order_id}</div>
            <div className="text-gray-600 text-sm mt-1">{success.msg}</div>
          </div>
          <Link to="/" className="inline-block px-8 py-3.5 gradient-brand text-white rounded-2xl font-syne font-bold shadow-lg shadow-emerald/30">🏠 হোমে ফিরুন</Link>
        </div>
      </div>
    );
  }

  return (
    <div style={{ background: '#f7fdf9' }} className="min-h-screen px-4 py-8">
      <div className="max-w-5xl mx-auto">
        <div className="flex items-center gap-3 mb-7">
          <Link to="/" className="bg-white border rounded-lg px-3.5 py-2 text-sm font-syne font-semibold text-gray-600 flex items-center gap-1.5">← ফিরুন</Link>
          <div>
            <h1 className="font-syne font-extrabold text-xl">🧾 Checkout</h1>
            <p className="text-gray-400 text-sm">অর্ডার সম্পন্ন করুন</p>
          </div>
        </div>

        {!user && (
          <div className="bg-yellow-50 border border-yellow-200 rounded-2xl px-5 py-4 mb-6 flex items-center gap-3">
            <span className="text-2xl">⚠️</span>
            <div className="flex-1">
              <div className="font-syne font-bold text-yellow-800 text-sm">Login করা নেই</div>
              <div className="text-yellow-700 text-sm mt-0.5">অর্ডার দিতে হলে আগে login করতে হবে।</div>
            </div>
            <button type="button" onClick={() => setLoginOpen(true)} className="px-4 py-2 bg-emerald text-white rounded-lg font-syne font-bold text-sm shrink-0">Login করুন</button>
          </div>
        )}

        <div className="grid grid-cols-1 lg:grid-cols-[1fr_380px] gap-6 items-start">
          <form onSubmit={submit} className="flex flex-col gap-5">
            <div className="bg-white rounded-3xl p-7" style={{ boxShadow: '0 2px 12px rgba(0,0,0,0.06)' }}>
              <h2 className="font-syne font-extrabold mb-5 flex items-center gap-2">🏠 Delivery Information</h2>

              {error && <div className="bg-red-50 border border-red-200 text-red-600 rounded-xl px-3.5 py-2.5 mb-4 text-sm font-semibold">{error}</div>}

              <div className="flex flex-col gap-4">
                <div>
                  <label className="block font-syne font-bold text-sm text-gray-700 mb-1.5">Full Name *</label>
                  <input value={form.name} onChange={(e) => setForm({ ...form, name: e.target.value })} placeholder="আপনার পুরো নাম" required className="w-full border-2 border-gray-200 bg-gray-50 rounded-xl px-3.5 py-3 text-sm outline-none focus:border-emerald" />
                </div>
                <div>
                  <label className="block font-syne font-bold text-sm text-gray-700 mb-1.5">Phone Number *</label>
                  <input value={form.phone} onChange={(e) => setForm({ ...form, phone: e.target.value })} placeholder="01XXXXXXXXX" maxLength={11} required className="w-full border-2 border-gray-200 bg-gray-50 rounded-xl px-3.5 py-3 text-sm outline-none focus:border-emerald" />
                </div>
                <div>
                  <label className="block font-syne font-bold text-sm text-gray-700 mb-1.5">Delivery Address *</label>
                  <textarea value={form.address} onChange={(e) => setForm({ ...form, address: e.target.value })} rows={3} required placeholder="সম্পূর্ণ ঠিকানা লিখুন — রাস্তা, এলাকা, জেলা..." className="w-full border-2 border-gray-200 bg-gray-50 rounded-xl px-3.5 py-3 text-sm outline-none focus:border-emerald resize-y" />
                </div>
                <div>
                  <label className="block font-syne font-bold text-sm text-gray-700 mb-1.5">Order Notes <span className="text-gray-400 font-normal">(optional)</span></label>
                  <textarea value={form.notes} onChange={(e) => setForm({ ...form, notes: e.target.value })} rows={2} placeholder="বিশেষ নির্দেশনা থাকলে লিখুন..." className="w-full border-2 border-gray-200 bg-gray-50 rounded-xl px-3.5 py-3 text-sm outline-none focus:border-emerald resize-y" />
                </div>
              </div>
            </div>

            <div className="bg-white rounded-3xl p-7" style={{ boxShadow: '0 2px 12px rgba(0,0,0,0.06)' }}>
              <h2 className="font-syne font-extrabold mb-5">💳 Payment Method *</h2>
              <div className="flex flex-col gap-3">
                {paymentMethods.map((pm) => {
                  const active = form.payment === pm.id;
                  return (
                    <label key={pm.id} className="flex items-center gap-3.5 px-5 py-4 rounded-2xl border-2 cursor-pointer" style={{ borderColor: active ? pm.color : '#e5e7eb', background: active ? `${pm.color}10` : '#fafafa' }}>
                      <input type="radio" name="payment" checked={active} onChange={() => setForm({ ...form, payment: pm.id })} className="accent-emerald w-4 h-4" />
                      <span className="text-2xl">{pm.icon}</span>
                      <div>
                        <div className="font-syne font-bold text-sm">{pm.label}</div>
                        <div className="text-xs text-gray-400">{pm.bn}</div>
                      </div>
                    </label>
                  );
                })}
              </div>
            </div>

            {/* mobile submit button (desktop uses the sidebar one via form attribute is skipped for simplicity) */}
            <button type="submit" disabled={loading || cart.length === 0} className="lg:hidden w-full py-3.5 gradient-brand rounded-2xl text-white font-syne font-extrabold shadow-lg shadow-emerald/30 disabled:opacity-50">
              {loading ? 'অর্ডার হচ্ছে...' : '✅ Place Order'}
            </button>
          </form>

          <div className="sticky top-6">
            <div className="bg-white rounded-3xl overflow-hidden" style={{ boxShadow: '0 2px 12px rgba(0,0,0,0.06)' }}>
              <div className="px-6 py-5" style={{ background: 'linear-gradient(135deg,#0a2e1e,#0d9f6e)' }}>
                <h3 className="font-syne font-extrabold text-white">📋 Order Summary</h3>
                <p className="text-white/65 text-sm mt-0.5">{cart.length}টি আইটেম</p>
              </div>

              <div className="px-6 py-4 border-b border-gray-100 max-h-[280px] overflow-y-auto">
                {cart.map((item) => (
                  <div key={item.medicine_id} className="flex items-center gap-2.5 py-2 border-b border-gray-50">
                    <div className="w-9 h-9 rounded-lg bg-mist flex items-center justify-center text-lg shrink-0">💊</div>
                    <div className="flex-1 min-w-0">
                      <div className="font-bold text-sm truncate">{item.name}</div>
                      <div className="text-xs text-gray-400">৳{item.price} × {item.qty}</div>
                    </div>
                    <div className="font-syne font-extrabold text-emerald text-sm shrink-0">৳{item.price * item.qty}</div>
                  </div>
                ))}
              </div>

              <div className="px-6 py-4 border-b border-gray-100">
                <div className="flex justify-between mb-2 text-sm text-gray-500"><span>Subtotal</span><span className="font-semibold">৳{cartTotals.total}</span></div>
                <div className="flex justify-between text-sm text-gray-500"><span>Delivery</span><span className={`font-semibold ${cartTotals.delivery_fee === 0 ? 'text-emerald-dark' : ''}`}>{cartTotals.delivery_fee === 0 ? '🎉 বিনামূল্যে' : `৳${cartTotals.delivery_fee}`}</span></div>
              </div>
              <div className="px-6 py-4 flex justify-between items-center">
                <span className="font-syne font-bold text-gray-700 text-sm">Total</span>
                <span className="font-syne font-black text-2xl gradient-text">৳{cartTotals.grand_total}</span>
              </div>

              <div className="px-6 pb-6">
                <button onClick={submit} disabled={loading || cart.length === 0} className="hidden lg:flex w-full py-3.5 gradient-brand rounded-2xl text-white font-syne font-extrabold shadow-lg shadow-emerald/30 items-center justify-center gap-2 disabled:opacity-50">
                  {loading ? 'অর্ডার হচ্ছে...' : '✅ Place Order'}
                </button>
                {!user && <p className="text-center text-xs text-amber-500 mt-2 font-semibold">⚠️ Login required to complete order</p>}
                <div className="flex justify-center gap-4 mt-4 pt-4 border-t border-gray-100">
                  {['🔒 Secure', '🚚 Fast Delivery', '✅ Genuine'].map((b) => <div key={b} className="text-xs text-gray-400 font-semibold">{b}</div>)}
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
