import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { api } from '../api';

const categoryIcons = {
  Cardiology: '❤️', Allergy: '🤧', Neurology: '🧠', Antibiotics: '💊', Vitamins: '🍎',
  Respiratory: '🫁', Orthopedic: '🦴', 'Eye Care': '👁️', Paracetamol: '💊', Gastroenterologist: '🫀',
};
const categoryColors = {
  Cardiology: { bg: '#fee2e2', accent: '#ef4444' },
  Allergy: { bg: '#fef3c7', accent: '#f59e0b' },
  Neurology: { bg: '#ede9fe', accent: '#8b5cf6' },
  Antibiotics: { bg: '#fce7f3', accent: '#ec4899' },
  Vitamins: { bg: '#d1fae5', accent: '#10b981' },
  Respiratory: { bg: '#e0f2fe', accent: '#0ea5e9' },
  Orthopedic: { bg: '#fef9c3', accent: '#eab308' },
  'Eye Care': { bg: '#f3e8ff', accent: '#a855f7' },
  Gastroenterologist: { bg: '#ffedd5', accent: '#f97316' },
};
const defaultColors = { bg: '#f0fdf4', accent: '#0d9f6e' };

export default function Categories() {
  const [categories, setCategories] = useState([]);

  useEffect(() => {
    api.get('/api/categories').then((data) => setCategories(data.categories || []));
  }, []);

  return (
    <div className="min-h-screen" style={{ background: '#f7fdf9' }}>
      <div className="px-4 sm:px-6 py-12 text-center" style={{ background: 'linear-gradient(135deg,#1a1040,#3b1f7a)' }}>
        <div className="inline-block rounded-full px-4 py-1.5 mb-4 font-syne font-bold text-xs tracking-widest uppercase" style={{ background: 'rgba(139,92,246,0.2)', color: '#a78bfa' }}>Browse by Category</div>
        <h1 className="font-syne font-extrabold text-white mb-3" style={{ fontSize: 'clamp(2rem,4vw,3rem)' }}>Medicine Categories</h1>
        <p className="text-white/70">আপনার প্রয়োজন অনুযায়ী medicine খুঁজুন</p>
      </div>

      <div className="max-w-7xl mx-auto px-4 sm:px-6 py-12">
        <div className="grid gap-6" style={{ gridTemplateColumns: 'repeat(auto-fill,minmax(280px,1fr))' }}>
          {categories.map((cat) => {
            const icon = categoryIcons[cat.name] || '💉';
            const colors = categoryColors[cat.name] || defaultColors;
            return (
              <Link key={cat.category_id} to={`/products?category=${cat.category_id}`} className="category-tile bg-white border-2 rounded-3xl p-8 flex items-center gap-5" style={{ borderColor: 'rgba(13,159,110,0.1)', boxShadow: '0 2px 12px rgba(0,0,0,0.04)' }}>
                <div className="w-16 h-16 rounded-2xl flex items-center justify-center text-3xl shrink-0" style={{ background: colors.bg }}>{icon}</div>
                <div className="flex-1">
                  <h3 className="font-syne font-extrabold mb-1.5">{cat.name}</h3>
                  <div className="flex items-center gap-2">
                    <div className="flex-1 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                      <div className="h-full rounded-full" style={{ background: `linear-gradient(90deg,${colors.accent},${colors.accent}88)`, width: `${Math.min(100, (cat.medicine_count / 210) * 100)}%` }} />
                    </div>
                    <span className="text-xs text-gray-400 shrink-0">{cat.medicine_count}</span>
                  </div>
                </div>
                <div className="shrink-0" style={{ color: colors.accent }}>→</div>
              </Link>
            );
          })}
        </div>
      </div>
    </div>
  );
}
