import { useState } from 'react';
import { useStore } from '../context/StoreContext';
import { api } from '../api';

export default function PrescriptionModal() {
  const { rxOpen, setRxOpen, user, showToast } = useStore();
  const [form, setForm] = useState({ patient_name: '', phone: '', location: '', duration: '', notes: '' });
  const [file, setFile] = useState(null);
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);

  if (!rxOpen) return null;

  const submit = async (e) => {
    e.preventDefault();
    if (!user) { setError('প্রেসক্রিপশন পাঠাতে Login করুন।'); return; }
    setError('');
    setLoading(true);
    try {
      const fd = new FormData();
      Object.entries(form).forEach(([k, v]) => fd.append(k, v));
      if (file) fd.append('image', file);

      const data = await api.post('/api/prescriptions', fd);
      if (data.success) {
        showToast(data.msg);
        setRxOpen(false);
        setForm({ patient_name: '', phone: '', location: '', duration: '', notes: '' });
        setFile(null);
      } else {
        setError(data.msg || 'পাঠানো যায়নি');
      }
    } catch {
      setError('⚠️ Server connection error।');
    }
    setLoading(false);
  };

  return (
    <div
      onClick={(e) => e.target === e.currentTarget && setRxOpen(false)}
      className="fixed inset-0 z-[80] bg-black/60 backdrop-blur-sm flex items-center justify-center p-4"
    >
      <div className="bg-white rounded-3xl w-full max-w-lg overflow-hidden shadow-2xl p-8 relative max-h-[90vh] overflow-y-auto">
        <button onClick={() => setRxOpen(false)} className="absolute top-6 right-6 text-2xl text-gray-400">×</button>
        <h2 className="font-syne font-extrabold text-2xl mb-1">📷 Prescription পাঠান</h2>
        <p className="text-gray-400 text-sm mb-5">আমরা review করে যোগাযোগ করব</p>

        {error && <div className="bg-red-50 border border-red-200 text-red-600 rounded-xl px-3.5 py-2.5 mb-4 text-sm">{error}</div>}

        <form onSubmit={submit} className="flex flex-col gap-3">
          <input value={form.patient_name} onChange={(e) => setForm({ ...form, patient_name: e.target.value })} placeholder="Patient Name" required className="w-full border-2 border-gray-200 bg-gray-50 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald" />
          <input value={form.phone} onChange={(e) => setForm({ ...form, phone: e.target.value })} placeholder="01XXXXXXXXX" required className="w-full border-2 border-gray-200 bg-gray-50 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald" />
          <input value={form.location} onChange={(e) => setForm({ ...form, location: e.target.value })} placeholder="Location / Address (optional)" className="w-full border-2 border-gray-200 bg-gray-50 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald" />
          <input value={form.duration} onChange={(e) => setForm({ ...form, duration: e.target.value })} placeholder="Duration (optional)" className="w-full border-2 border-gray-200 bg-gray-50 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald" />
          <textarea value={form.notes} onChange={(e) => setForm({ ...form, notes: e.target.value })} placeholder="Notes (optional)" rows={2} className="w-full border-2 border-gray-200 bg-gray-50 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald resize-y" />
          <input type="file" accept="image/*" onChange={(e) => setFile(e.target.files?.[0] || null)} className="text-sm" />

          <button type="submit" disabled={loading} className="w-full py-3.5 mt-2 gradient-brand rounded-xl font-syne font-bold text-white shadow-lg shadow-emerald/30 disabled:opacity-60">
            {loading ? 'পাঠানো হচ্ছে...' : 'পাঠান'}
          </button>
        </form>
      </div>
    </div>
  );
}
