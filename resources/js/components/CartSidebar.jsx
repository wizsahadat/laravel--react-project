import { useNavigate } from 'react-router-dom';
import { useStore } from '../context/StoreContext';

export default function CartSidebar() {
  const { cart, cartOpen, setCartOpen, updateCartQty, cartTotals } = useStore();
  const navigate = useNavigate();

  return (
    <>
      <div
        onClick={() => setCartOpen(false)}
        className={`fixed inset-0 z-[70] bg-black/40 backdrop-blur-sm transition-opacity duration-300 ${cartOpen ? 'opacity-100' : 'opacity-0 pointer-events-none'}`}
      />
      <div
        className="fixed top-0 right-0 bottom-0 z-[71] w-full max-w-[400px] bg-white shadow-2xl flex flex-col transition-transform duration-300"
        style={{ transform: cartOpen ? 'translateX(0)' : 'translateX(100%)' }}
      >
        <div className="p-6 gradient-brand flex items-center justify-between">
          <div>
            <h2 className="font-syne font-extrabold text-white text-lg">🛒 Your Cart</h2>
            <p className="text-xs text-white/70 mt-1">
              {cart.length} item{cart.length !== 1 ? 's' : ''}
              {cartTotals.total >= 500 ? ' · 🎉 Free delivery!' : ` · ৳${500 - cartTotals.total} more for free delivery`}
            </p>
          </div>
          <button onClick={() => setCartOpen(false)} className="w-9 h-9 rounded-full bg-white/20 text-white flex items-center justify-center text-xl">×</button>
        </div>

        <div className="flex-1 overflow-y-auto p-4">
          {cart.length === 0 ? (
            <div className="h-full flex flex-col items-center justify-center gap-3 text-center">
              <div className="text-5xl opacity-30">🛒</div>
              <p className="font-syne font-semibold text-gray-500">Cart খালি</p>
              <p className="text-sm text-gray-400">ওষুধ যোগ করুন</p>
            </div>
          ) : cart.map((item) => (
            <div key={item.medicine_id} className="flex items-center gap-3 py-3 border-b border-gray-100">
              <div className="rounded-xl bg-mist flex items-center justify-center text-xl shrink-0 overflow-hidden" style={{ width: 52, height: 52 }}>
                {item.image ? <img src={item.image} alt={item.name} className="w-full h-full object-cover" /> : '💊'}
              </div>
              <div className="flex-1 min-w-0">
                <div className="font-syne font-bold text-sm truncate">{item.name}</div>
                <div className="text-sm text-emerald font-semibold mt-0.5">৳{item.price} × {item.qty} = <strong>৳{item.price * item.qty}</strong></div>
              </div>
              <div className="flex items-center gap-1.5 shrink-0">
                <button onClick={() => updateCartQty(item.medicine_id, item.qty - 1)} className="w-7 h-7 rounded-lg bg-gray-100 font-bold">−</button>
                <span className="font-syne font-bold text-sm w-5 text-center">{item.qty}</span>
                <button onClick={() => updateCartQty(item.medicine_id, item.qty + 1)} className="w-7 h-7 rounded-lg bg-emerald text-white font-bold">+</button>
              </div>
            </div>
          ))}
        </div>

        {cart.length > 0 && (
          <div className="p-5 border-t border-gray-100 bg-gray-50">
            <div className="flex justify-between text-sm text-gray-500 mb-1"><span>Subtotal</span><span className="font-semibold">৳{cartTotals.total}</span></div>
            <div className="flex justify-between text-sm text-gray-500 mb-3"><span>Delivery</span><span className={`font-semibold ${cartTotals.delivery_fee === 0 ? 'text-emerald-dark' : ''}`}>{cartTotals.delivery_fee === 0 ? '🎉 Free' : `৳${cartTotals.delivery_fee}`}</span></div>
            <div className="flex justify-between items-center mb-4">
              <span className="font-syne font-bold text-gray-700">Total</span>
              <span className="font-syne font-black text-2xl gradient-text">৳{cartTotals.grand_total}</span>
            </div>
            <button
              onClick={() => { setCartOpen(false); navigate('/checkout'); }}
              className="block text-center w-full py-3.5 gradient-brand rounded-2xl font-syne font-extrabold text-white shadow-lg shadow-emerald/30 hover:-translate-y-0.5 transition-transform"
            >
              🚀 Checkout করুন →
            </button>
          </div>
        )}
      </div>
    </>
  );
}
