import { useState } from 'react';
import { useStore } from '../context/StoreContext';
import { api } from '../api';

export default function LoginModal() {
  const { loginOpen, setLoginOpen, setUser, showToast } = useStore();
  const [tab, setTab] = useState('login');
  const [form, setForm] = useState({ name: '', email: '', phone: '', password: '' });
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);

  if (!loginOpen) return null;

  const submit = async (e) => {
    e.preventDefault();
    setError('');
    setLoading(true);
    try {
      const data = tab === 'login'
        ? await api.post('/api/login', { email: form.email, password: form.password })
        : await api.post('/api/register', form);

      if (data.success) {
        setUser({ name: data.name, role: data.role });
        showToast(data.msg);
        setLoginOpen(false);
      } else {
        setError(data.msg || 'কিছু ভুল হয়েছে');
      }
    } catch {
      setError('⚠️ Server connection error।');
    }
    setLoading(false);
  };

  return (
    <div
      onClick={(e) => e.target === e.currentTarget && setLoginOpen(false)}
      className="fixed inset-0 z-[80] bg-black/60 backdrop-blur-sm flex items-center justify-center p-4"
    >
      <div className="bg-white rounded-3xl w-full max-w-3xl overflow-hidden shadow-2xl grid grid-cols-1 md:grid-cols-2">
        <div className="hidden md:flex flex-col items-center justify-center text-center p-12" style={{ background: 'linear-gradient(160deg,#0a2e1e 0%,#0d9f6e 100%)' }}>
          <div className="text-5xl mb-4">🌿</div>
          <h2 className="font-syne font-extrabold text-2xl text-white mb-3">MediCare Pharmacy</h2>
          <p className="text-white/70 text-sm leading-relaxed">Login করুন — order দিন, prescription upload করুন, order track করুন।</p>
          <div className="mt-6 flex flex-col gap-2">
            <div className="text-sm text-white/80">✅ Genuine medicines</div>
            <div className="text-sm text-white/80">🚚 Fast home delivery</div>
            <div className="text-sm text-white/80">🕐 24/7 service</div>
          </div>
        </div>

        <div className="p-8 relative">
          <button onClick={() => setLoginOpen(false)} className="absolute top-6 right-6 text-2xl text-gray-400">×</button>
          <h2 className="font-syne font-extrabold text-2xl mb-1">{tab === 'login' ? 'Welcome Back!' : 'Create Account'}</h2>
          <p className="text-gray-400 text-sm mb-5">{tab === 'login' ? 'আপনার account-এ login করুন' : 'নতুন account তৈরি করুন'}</p>

          <div className="grid grid-cols-2 bg-gray-100 rounded-xl p-1 mb-5">
            <button onClick={() => setTab('login')} className={`py-2 rounded-lg font-syne font-bold text-sm ${tab === 'login' ? 'bg-white text-emerald shadow-sm' : 'text-gray-400'}`}>Login</button>
            <button onClick={() => setTab('register')} className={`py-2 rounded-lg font-syne font-bold text-sm ${tab === 'register' ? 'bg-white text-emerald shadow-sm' : 'text-gray-400'}`}>Register</button>
          </div>

          {error && <div className="bg-red-50 border border-red-200 text-red-600 rounded-xl px-3.5 py-2.5 mb-4 text-sm">{error}</div>}

          <form onSubmit={submit} className="flex flex-col gap-2.5">
            {tab === 'register' && (
              <input value={form.name} onChange={(e) => setForm({ ...form, name: e.target.value })} placeholder="আপনার নাম" required className="w-full border-2 border-gray-200 bg-gray-50 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald" />
            )}
            <input type="email" value={form.email} onChange={(e) => setForm({ ...form, email: e.target.value })} placeholder="Email Address" required className="w-full border-2 border-gray-200 bg-gray-50 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald" />
            {tab === 'register' && (
              <input value={form.phone} onChange={(e) => setForm({ ...form, phone: e.target.value })} placeholder="Phone Number (01XXXXXXXXX)" className="w-full border-2 border-gray-200 bg-gray-50 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald" />
            )}
            <input type="password" value={form.password} onChange={(e) => setForm({ ...form, password: e.target.value })} placeholder="Password" required className="w-full border-2 border-gray-200 bg-gray-50 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald" />

            <button type="submit" disabled={loading} className="w-full py-3.5 mt-2 gradient-brand rounded-xl font-syne font-bold text-white shadow-lg shadow-emerald/30 disabled:opacity-60">
              {loading ? 'অপেক্ষা করুন...' : `→ ${tab === 'login' ? 'Login' : 'Register'} করুন`}
            </button>
          </form>
        </div>
      </div>
    </div>
  );
}
