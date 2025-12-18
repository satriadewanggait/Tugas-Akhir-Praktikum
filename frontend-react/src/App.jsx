import { Routes, Route, Link, useNavigate } from "react-router-dom";
import Login from "./pages/Login";
import PostList from "./pages/PostList";
import PostForm from "./pages/PostForm";

export default function App() {
    const navigate = useNavigate();
    const token = localStorage.getItem("token");

    const logout = () => {
        localStorage.removeItem("token");
        navigate("/login");
    };

    return (
        <div className="min-h-screen bg-gray-900 text-gray-100">
            
            {/* ===== NAVBAR DARK ===== */}
            <nav className="bg-gray-800 shadow-lg border-b border-gray-700">
                <div className="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
                    
                    {/* Logo */}
                    <Link
                        to="/"
                        className="text-white text-2xl font-bold tracking-wide"
                    >
                        RekayasaWeb
                    </Link>

                    {/* MENU */}
                    <div className="flex items-center gap-3">
                        {token && (
                            <Link
                                to="/posts/create"
                                className="px-4 py-2 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-700 transition"
                            >
                                + Buat Post
                            </Link>
                        )}

                        {!token ? (
                            <Link
                                to="/login"
                                className="px-5 py-2 bg-gray-200 text-gray-900 rounded-lg font-semibold hover:bg-white transition"
                            >
                                Login
                            </Link>
                        ) : (
                            <button
                                onClick={logout}
                                className="px-5 py-2 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition"
                            >
                                Logout
                            </button>
                        )}
                    </div>
                </div>
            </nav>

            {/* ===== PAGE CONTENT ===== */}
            <main className="max-w-6xl mx-auto p-6">
                <Routes>
                    <Route path="/" element={<PostList />} />
                    <Route path="/login" element={<Login />} />
                    <Route path="/posts/create" element={<PostForm />} />
                    <Route path="/posts/edit/:id" element={<PostForm />} />
                </Routes>
            </main>
        </div>
    );
}
