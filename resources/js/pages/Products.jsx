import { useEffect, useState } from 'react';
import { useSearchParams } from 'react-router-dom';
import { api } from '../api';
import MedicineCard from '../components/MedicineCard';

export default function Products() {
  const [params, setParams] = useSearchParams();
  const [medicines, setMedicines] = useState(null);
  const [categories, setCategories] = useState([]);

  const q = params.get('q') || '';
  const category = params.get('category') || '';
  const type = params.get('type') || '';
  const sort = params.get('sort') || 'name';
  const page = params.get('page') || '1';

  useEffect(() => {
    const qs = new URLSearchParams({ q, category, type, sort, page }).toString();
    api.get(`/api/products?${qs}`).then((data) => {
      setMedicines(data.medicines);
      setCategories(data.categories || []);
    });
  }, [q, category, type, sort, page]);

  const update = (key, value) => {
    const next = new URLSearchParams(params);
    if (value) next.set(key, value); else next.delete(key);
    next.delete('page');
    setParams(next);
  };

  const goToPage = (p) => {
    const next = new URLSearchParams(params);
    next.set('page', p);
    setParams(next);
  };

  return (
    <div className="min-h-screen" style={{ background: '#f7fdf9' }}>
      <div className="px-4 sm:px-6 py-12" style={{ background: 'linear-gradient(135deg,#0a2e1e,#0d9f6e)' }}>
        <div className="max-w-7xl mx-auto">
          <h1 className="font-syne font-extrabold text-white mb-2" style={{ fontSize: 'clamp(1.8rem,4vw,2.8rem)' }}>All Medicines</h1>
          <p className="text-white/70">{medicines?.total ?? '...'} medicine available</p>
        </div>
      </div>

      <div className="max-w-7xl mx-auto px-4 sm:px-6 py-8">
        <div className="bg-white rounded-3xl p-6 mb-8 flex flex-wrap gap-4 items-center" style={{ boxShadow: '0 4px 20px rgba(0,0,0,0.06)' }}>
          <div className="flex-1 min-w-[220px] flex items-center gap-2 bg-mist border-2 border-emerald/20 rounded-xl px-3.5 py-2">
            <span>🔍</span>
            <input
              type="text" defaultValue={q}
              onKeyDown={(e) => e.key === 'Enter' && update('q', e.currentTarget.value)}
              onBlur={(e) => update('q', e.currentTarget.value)}
              placeholder="Medicine বা generic name..."
              className="border-none outline-none bg-transparent text-sm flex-1"
            />
          </div>

          <select value={category} onChange={(e) => update('category', e.target.value)} className="border-2 border-emerald/20 bg-mist rounded-xl px-3.5 py-2 text-sm outline-none">
            <option value="">All Categories</option>
            {categories.map((c) => <option key={c.category_id} value={c.category_id}>{c.name}</option>)}
          </select>

          <div className="flex gap-1.5">
            {[['', 'ALL'], ['OTC', 'OTC'], ['Prescription', 'RX']].map(([val, label]) => (
              <button key={label} onClick={() => update('type', val)} className={`px-4 py-2 rounded-lg font-syne font-bold text-sm ${type === val ? 'bg-emerald text-white' : 'bg-gray-100 text-gray-500'}`}>{label}</button>
            ))}
          </div>

          <select value={sort} onChange={(e) => update('sort', e.target.value)} className="border-2 border-emerald/20 bg-mist rounded-xl px-3.5 py-2 text-sm outline-none">
            <option value="name">Name A-Z</option>
            <option value="price_asc">Price: Low → High</option>
            <option value="price_desc">Price: High → Low</option>
          </select>
        </div>

        {!medicines ? (
          <p className="text-center text-gray-400 py-16">লোড হচ্ছে...</p>
        ) : medicines.data.length === 0 ? (
          <div className="text-center py-16 bg-white rounded-3xl">
            <div className="text-5xl mb-4">🔍</div>
            <h3 className="font-syne font-bold text-lg mb-2">কোনো medicine পাওয়া যায়নি</h3>
            <p className="text-gray-400">অন্য keyword বা filter চেষ্টা করুন</p>
          </div>
        ) : (
          <>
            <div className="grid gap-5" style={{ gridTemplateColumns: 'repeat(auto-fill,minmax(240px,1fr))' }}>
              {medicines.data.map((m) => <MedicineCard key={m.medicine_id} m={m} />)}
            </div>

            {medicines.last_page > 1 && (
              <div className="mt-10 flex justify-center gap-2">
                {Array.from({ length: medicines.last_page }, (_, i) => i + 1).map((p) => (
                  <button key={p} onClick={() => goToPage(p)} className={`w-9 h-9 rounded-lg font-syne font-bold text-sm ${Number(page) === p ? 'bg-emerald text-white' : 'bg-white text-gray-500 border'}`}>{p}</button>
                ))}
              </div>
            )}
          </>
        )}
      </div>
    </div>
  );
}
