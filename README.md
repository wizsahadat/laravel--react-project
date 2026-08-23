# MediCare Pharmacy — Laravel + React (একই প্রোজেক্ট)

আগে `medicare-laravel` (backend, Blade) আর `medicare-react` (frontend, standalone
Vite app) দুটো আলাদা ফোল্ডারে ছিল। এখন সব **একটাই Laravel প্রোজেক্টে**, Laravel
এর নিজস্ব [Vite integration](https://laravel.com/docs/vite) দিয়ে React রান হয় —
আলাদা কোনো frontend সার্ভার, প্রক্সি, বা CORS সেটআপ লাগে না।

## কী পরিবর্তন হয়েছে

| আগে | এখন |
|---|---|
| `medicare-react/src/*` | `resources/js/*` |
| `medicare-react/src/styles/index.css` | `resources/css/app.css` |
| `medicare-react/index.html` | `resources/views/store.blade.php` (+ `@vite(...)`) |
| আলাদা `vite.config.js` (proxy দিয়ে) | root এ `vite.config.js` (`laravel-vite-plugin` দিয়ে) |
| আলাদা `package.json` | root এ একটাই `package.json` (React + Laravel Vite deps) |
| Home/Products/Categories/Checkout ব্লেড রুট | `routes/web.php` এ `Route::fallback()` — React Router ক্লায়েন্ট-সাইডে হ্যান্ডেল করে |

`/api/*` (JSON, session-based) আর `/admin/*` (Blade admin panel) রুট আগের মতোই
আছে, কিছু বদলায়নি। `resources/js/api.js` আগে থেকেই relative path (`/api/...`)
ব্যবহার করত, তাই এক origin এ চলে আসায় বাড়তি কোনো কোড পরিবর্তন লাগেনি।

## সেটআপ

```bash
composer install
npm install

cp .env.example .env   # অথবা এতে থাকা .env ফাইলটাই ব্যবহার করুন
php artisan key:generate

# ডাটাবেজ তৈরি করে database/medicare_full.sql ইম্পোর্ট করুন, অথবা:
php artisan migrate --seed
```

দুটো টার্মিনালে (dev মোডে):

```bash
php artisan serve        # http://localhost:8000  — পুরো অ্যাপ এখান থেকেই খুলবে
npm run dev               # Vite dev server (HMR) — Laravel নিজে থেকেই এটার সাথে কানেক্ট করে
```

`http://localhost:8000` এ ব্রাউজারে খুললেই React storefront (Home, Products,
Categories, Checkout) দেখা যাবে; `/admin` এ আগের Blade admin panel, আর `/api/*`
এ JSON API — সবকিছু একই Laravel সার্ভার থেকে সার্ভ হচ্ছে।

## প্রোডাকশন বিল্ড

```bash
npm run build             # resources/js + resources/css → public/build
```

`.env` এ `APP_ENV=production`, `APP_DEBUG=false` সেট করুন, তারপর সার্ভারে
স্ট্যান্ডার্ড Laravel ডিপ্লয়মেন্ট (nginx/Apache document root → `public/`)।
