import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { api } from '../api';
import MedicineCard from '../components/MedicineCard';
import ExpandablePanels from '../components/ExpandablePanels';

const categoryIcons = {
  Cardiology: '❤️', Allergy: '🤧', Neurology: '🧠', Antibiotics: '💊', Vitamins: '🍎',
  Respiratory: '🫁', Orthopedic: '🦴', 'Eye Care': '👁️', Paracetamol: '💊',
  Gastroenterologist: '🫀', Diabetes: '🩺',
};
const categoryColors = {
  Cardiology: '#fee2e2', Allergy: '#fef3c7', Neurology: '#ede9fe', Antibiotics: '#fce7f3',
  Vitamins: '#d1fae5', Respiratory: '#e0f2fe', Orthopedic: '#fef9c3', 'Eye Care': '#f3e8ff',
};
const features = [
  { icon: '🛡️', title: '100% Genuine Medicines', desc: 'সরকার অনুমোদিত, licensed companies থেকে সংগৃহীত সকল medicine।', color: '#0d9f6e' },
  { icon: '📋', title: 'Detailed Drug Information', desc: 'Dosage, side effects, contraindications, generic name সহ বিস্তারিত তথ্য।', color: '#8b5cf6' },
  { icon: '🚚', title: 'Fast Home Delivery', desc: 'ঢাকায় ২৪ ঘণ্টা এবং অন্যান্য শহরে ৭২ ঘণ্টার মধ্যে নিশ্চিত delivery।', color: '#f97316' },
  { icon: '🔍', title: 'Smart Search', desc: 'Generic name বা brand name দিয়ে দ্রুত medicine খুঁজুন।', color: '#0ea5e9' },
  { icon: '👨‍⚕️', title: 'Pharmacist Consultation', desc: 'Expert pharmacist থেকে পরামর্শ নিন বিনামূল্যে।', color: '#ec4899' },
  { icon: '🔒', title: 'Secure Payments', desc: 'bKash, Nagad, Card সহ নিরাপদ payment options।', color: '#10b981' },
];
const stats = [['900+', 'Medicines'], ['10', 'Categories'], ['24hr', 'Dhaka Delivery'], ['100%', 'Genuine']];

// Demo data for the interactive expandable panels (project/order-tracker style component)
const trackerPanels = [
  { id: 'ongoing', title: 'Ongoing', icon: '🚚', count: 2, items: [{ label: 'Order #1042', sub: 'Out for delivery — ETA 2hr' }, { label: 'Order #1039', sub: 'Packed, awaiting pickup' }] },
  { id: 'completed', title: 'Completed', icon: '✅', count: 3, items: [{ label: 'Order #1031', sub: 'Delivered · ৳540' }, { label: 'Order #1024', sub: 'Delivered · ৳210' }, { label: 'Order #1015', sub: 'Delivered · ৳980' }] },
  { id: 'upcoming', title: 'Upcoming', icon: '🗓️', count: 1, items: [{ label: 'Refill reminder', sub: 'Metformin — due in 4 days' }] },
];

export default function Home() {
  const [categories, setCategories] = useState([]);
  const [featured, setFeatured] = useState([]);

  useEffect(() => {
    api.get('/api/home').then((data) => {
      setCategories(data.categories || []);
      setFeatured(data.featured || []);
    });
  }, []);

  return (
    <>
      <section className="relative min-h-[80vh] flex items-center overflow-hidden" style={{ background: 'linear-gradient(135deg,#0a2e1e 0%,#0d4a32 50%,#125e40 100%)' }}>
        <div className="absolute inset-0" style={{ backgroundImage: 'radial-gradient(circle at 20% 50%, #0d9f6e22 0%, transparent 50%), radial-gradient(circle at 80% 20%, #0d9f6e15 0%, transparent 40%)' }} />
        {Array.from({ length: 10 }).map((_, i) => (
          <div key={i} className="absolute rounded-full animate-float" style={{ width: 20 + (i % 4) * 15, height: 10 + (i % 3) * 6, background: '#0d9f6e18', left: `${(i * 9) % 100}%`, top: `${(i * 13 + 10) % 90}%`, animationDelay: `${i * 0.3}s` }} />
        ))}

        <div className="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 w-full">
          <div className="max-w-2xl">
            <div className="inline-flex items-center gap-2 rounded-full px-4 py-1.5 mb-6 animate-fadeUp" style={{ background: '#0d9f6e22', border: '1px solid #0d9f6e44' }}>
              <span>💊</span>
              <span className="font-syne font-bold text-xs text-emerald tracking-wider">MEDICARE PHARMACY</span>
            </div>
            <h1 className="font-syne font-extrabold text-white leading-tight mb-1 animate-fadeUp delay-1" style={{ fontSize: 'clamp(2.5rem,6vw,4.5rem)' }}>Your Health,</h1>
            <h1 className="font-serifitalic text-emerald leading-tight mb-6 animate-fadeUp delay-2" style={{ fontSize: 'clamp(2.5rem,6vw,4.5rem)' }}>Our Priority</h1>
            <p className="text-white/75 mb-10 max-w-md animate-fadeUp delay-3" style={{ fontSize: 'clamp(1rem,2vw,1.2rem)' }}>Genuine medicines, and fast doorstep delivery</p>

            <div className="flex gap-4 flex-wrap animate-fadeUp delay-4">
              <Link to="/products" className="gradient-brand rounded-2xl px-7 py-3.5 font-syne font-bold text-white shadow-xl shadow-emerald/40 flex items-center gap-2 hover:-translate-y-0.5 transition-transform">💊 Browse Medicines</Link>
              <Link to="/categories" className="rounded-2xl px-7 py-3.5 font-syne font-bold text-white flex items-center gap-2 border-2 border-white/30 bg-white/10 backdrop-blur hover:bg-white/20">📋 View Categories</Link>
            </div>
          </div>

          <div className="flex gap-8 mt-16 flex-wrap">
            {stats.map(([num, label]) => (
              <div key={label}>
                <div className="font-syne font-extrabold text-2xl text-emerald">{num}</div>
                <div className="text-sm text-white/60 font-medium">{label}</div>
              </div>
            ))}
          </div>
        </div>
      </section>

      <section className="py-20 px-4 sm:px-6 bg-white">
        <div className="max-w-7xl mx-auto">
          <div className="text-center mb-12">
            <div className="inline-block bg-emerald/10 text-emerald rounded-full px-4 py-1.5 mb-4 font-syne font-bold text-xs tracking-widest uppercase">Browse by Category</div>
            <h2 className="font-syne font-extrabold mb-3" style={{ fontSize: 'clamp(1.8rem,4vw,2.8rem)' }}>Medicine Categories</h2>
            <p className="text-gray-400">আপনার প্রয়োজন অনুযায়ী medicine খুঁজুন</p>
          </div>
          <div className="grid gap-4" style={{ gridTemplateColumns: 'repeat(auto-fill,minmax(180px,1fr))' }}>
            {categories.map((cat) => {
              const icon = categoryIcons[cat.name] || '💉';
              const color = categoryColors[cat.name] || '#f0fdf4';
              return (
                <Link key={cat.category_id} to={`/products?category=${cat.category_id}`} className="category-tile bg-white border-2 rounded-2xl p-6 text-center block" style={{ borderColor: 'rgba(13,159,110,0.1)' }}>
                  <div className="w-14 h-14 rounded-2xl mx-auto mb-3 flex items-center justify-center text-2xl" style={{ background: color }}>{icon}</div>
                  <div className="font-syne font-bold text-sm mb-1">{cat.name}</div>
                  <div className="text-xs text-gray-400">{cat.medicine_count} medicines</div>
                </Link>
              );
            })}
          </div>
        </div>
      </section>

      <section className="py-20 px-4 sm:px-6" style={{ background: '#f7fdf9' }}>
        <div className="max-w-7xl mx-auto">
          <div className="flex items-end justify-between mb-10 flex-wrap gap-4">
            <div>
              <div className="inline-block bg-emerald/10 text-emerald rounded-full px-4 py-1.5 mb-3 font-syne font-bold text-xs tracking-widest uppercase">Track Orders</div>
              <h2 className="font-syne font-extrabold" style={{ fontSize: 'clamp(1.5rem,3vw,2.2rem)' }}>Ongoing, Completed & Upcoming</h2>
              <p className="text-gray-400 mt-1">প্যানেলে ক্লিক করে বিস্তারিত দেখুন</p>
            </div>
          </div>
          <ExpandablePanels panels={trackerPanels} />
        </div>
      </section>

      <section className="py-20 px-4 sm:px-6" style={{ background: '#fff' }}>
        <div className="max-w-7xl mx-auto">
          <div className="flex items-end justify-between mb-10 flex-wrap gap-4">
            <div>
              <div className="inline-block bg-emerald/10 text-emerald rounded-full px-4 py-1.5 mb-3 font-syne font-bold text-xs tracking-widest uppercase">Featured</div>
              <h2 className="font-syne font-extrabold" style={{ fontSize: 'clamp(1.5rem,3vw,2.2rem)' }}>Popular Medicines</h2>
              <p className="text-gray-400 mt-1">Click করুন — Dosage, Side Effects, Generic Name সহ বিস্তারিত দেখুন</p>
            </div>
            <Link to="/products" className="border-2 border-emerald rounded-xl px-5 py-2.5 font-syne font-bold text-sm text-emerald hover:bg-emerald hover:text-white transition-colors">View All →</Link>
          </div>

          {featured.length === 0 ? (
            <p className="text-center text-gray-400 py-12">কোনো featured medicine নেই।</p>
          ) : (
            <div className="grid gap-5" style={{ gridTemplateColumns: 'repeat(auto-fill,minmax(240px,1fr))' }}>
              {featured.map((m) => <MedicineCard key={m.medicine_id} m={m} />)}
            </div>
          )}
        </div>
      </section>

      <section className="py-20 px-4 sm:px-6 bg-white">
        <div className="max-w-7xl mx-auto">
          <div className="text-center mb-12">
            <div className="inline-block bg-emerald/10 text-emerald rounded-full px-4 py-1.5 mb-4 font-syne font-bold text-xs tracking-widest uppercase">Why Medicare</div>
            <h2 className="font-serifitalic" style={{ fontSize: 'clamp(2rem,4vw,3rem)' }}>আমাদের বিশেষত্ব</h2>
          </div>
          <div className="grid gap-5" style={{ gridTemplateColumns: 'repeat(auto-fill,minmax(300px,1fr))' }}>
            {features.map((f) => (
              <div key={f.title} className="bg-white border-2 rounded-2xl p-7 hover:-translate-y-1 transition-transform" style={{ borderColor: 'rgba(13,159,110,0.08)', borderTop: `4px solid ${f.color}` }}>
                <div className="rounded-2xl flex items-center justify-center text-2xl mb-4" style={{ width: 52, height: 52, background: `${f.color}22` }}>{f.icon}</div>
                <h3 className="font-syne font-bold mb-2">{f.title}</h3>
                <p className="text-sm text-gray-500 leading-relaxed">{f.desc}</p>
              </div>
            ))}
          </div>
        </div>
      </section>
    </>
  );
}
