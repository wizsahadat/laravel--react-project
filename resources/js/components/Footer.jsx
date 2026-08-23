import { Link } from 'react-router-dom';

export default function Footer() {
  return (
    <footer className="pt-16 px-4 sm:px-6 text-white/75" style={{ background: 'linear-gradient(160deg, #0a2e1e 0%, #0d4a32 60%, #0a3d28 100%)' }}>
      <div className="max-w-7xl mx-auto">
        <div className="grid grid-cols-1 md:grid-cols-4 gap-10 pb-12 border-b border-white/10">
          <div>
            <div className="flex items-center gap-2.5 mb-4">
              <div className="w-9 h-9 rounded-lg bg-white/15 flex items-center justify-center text-xl">🌿</div>
              <span className="font-syne font-extrabold text-lg text-white">MediCare Pharmacy</span>
            </div>
            <p className="text-sm leading-relaxed text-white/60 max-w-xs">Bangladesh's most reliable online pharmacy. Genuine medicines, detailed drug info, and fast delivery.</p>
          </div>

          <div>
            <h4 className="font-syne font-bold text-white mb-4">Quick Links</h4>
            <div className="flex flex-col gap-2.5 text-sm">
              <Link to="/" className="text-white/60 hover:text-white">Home</Link>
              <Link to="/products" className="text-white/60 hover:text-white">Products</Link>
              <Link to="/categories" className="text-white/60 hover:text-white">Categories</Link>
            </div>
          </div>

          <div>
            <h4 className="font-syne font-bold text-white mb-4">Categories</h4>
            <div className="flex flex-col gap-2.5 text-sm">
              {['Cardiology', 'Antibiotics', 'Neurology', 'Vitamins', 'Respiratory'].map((cat) => (
                <Link key={cat} to="/categories" className="text-white/60 hover:text-white">{cat}</Link>
              ))}
            </div>
          </div>

          <div>
            <h4 className="font-syne font-bold text-white mb-4">Contact Us</h4>
            <div className="flex flex-col gap-3 text-sm text-white/65">
              <div className="flex gap-2.5"><span>📍</span><span>Siddhirgonj, Narayangonj</span></div>
              <div className="flex gap-2.5"><span>📞</span><span>+880 1827505973</span></div>
              <div className="flex gap-2.5"><span>✉️</span><span>wizsahadat@gmail.com</span></div>
              <div className="flex gap-2.5"><span>🕐</span><span>Open 24/7</span></div>
            </div>
          </div>
        </div>

        <div className="py-5 flex items-center justify-center text-xs text-white/30">
          <span>© 2026 MediCare Pharmacy — All Rights Reserved</span>
        </div>
      </div>
    </footer>
  );
}
