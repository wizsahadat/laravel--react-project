import { useStore } from '../context/StoreContext';

export default function Toast() {
  const { toast } = useStore();
  if (!toast) return null;

  return (
    <div className="fixed bottom-6 left-1/2 -translate-x-1/2 z-[100] bg-ink text-white px-5 py-3 rounded-xl shadow-2xl text-sm font-semibold animate-fadeUp">
      {toast}
    </div>
  );
}
