import { Routes, Route } from 'react-router-dom';
import { StoreProvider } from './context/StoreContext';
import Navbar from './components/Navbar';
import Footer from './components/Footer';
import CartSidebar from './components/CartSidebar';
import LoginModal from './components/LoginModal';
import PrescriptionModal from './components/PrescriptionModal';
import Toast from './components/Toast';
import Home from './pages/Home';
import Products from './pages/Products';
import Categories from './pages/Categories';
import Checkout from './pages/Checkout';

export default function App() {
  return (
    <StoreProvider>
      <Navbar />
      <main>
        <Routes>
          <Route path="/" element={<Home />} />
          <Route path="/products" element={<Products />} />
          <Route path="/categories" element={<Categories />} />
          <Route path="/checkout" element={<Checkout />} />
        </Routes>
      </main>
      <Footer />

      <CartSidebar />
      <LoginModal />
      <PrescriptionModal />
      <Toast />
    </StoreProvider>
  );
}
