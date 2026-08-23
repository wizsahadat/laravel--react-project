import { useStore } from '../context/StoreContext';

export default function MedicineCard({ m }) {
  const { addToCart } = useStore();

  return (
    <div className="medicine-card bg-white rounded-3xl border overflow-hidden relative" style={{ borderColor: 'rgba(13,159,110,0.1)', boxShadow: '0 2px 12px rgba(0,0,0,0.04)' }}>
      <div
        className="absolute top-3 left-3 z-10 rounded-md px-2 py-0.5 text-white text-[0.68rem] font-extrabold font-syne tracking-wide"
        style={{ background: m.type === 'OTC' ? '#0d9f6e' : '#f43f5e' }}
      >
        {m.type}
      </div>

      <div className="h-40 flex items-center justify-center overflow-hidden" style={{ background: 'linear-gradient(135deg,#f0fdf8,#e6ffee)' }}>
        <img src={m.image_url} alt={m.name} className="w-full h-full object-cover" onError={(e) => { e.currentTarget.onerror = null; e.currentTarget.src = '/images/default.png'; }} />
      </div>

      <div className="p-4">
        <div className="text-[0.7rem] font-bold text-emerald font-syne tracking-wide uppercase mb-1">{m.company || m.company_name || 'Unknown'}</div>
        <h3 className="font-syne font-bold text-base mb-0.5">{m.name}</h3>
        <p className="text-sm text-gray-400 mb-4">{m.generic_name}</p>

        <div className="flex items-center justify-between">
          <div className="font-syne font-extrabold text-lg gradient-text">৳{m.price}</div>
          <button
            onClick={() => addToCart(m.medicine_id)}
            className="w-9 h-9 rounded-xl gradient-brand text-white text-lg shadow-md shadow-emerald/30"
          >
            +
          </button>
        </div>
      </div>
    </div>
  );
}
