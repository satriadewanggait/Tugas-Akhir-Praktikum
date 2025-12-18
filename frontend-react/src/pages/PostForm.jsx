import { useEffect, useState } from "react";
import { useNavigate, useParams } from "react-router-dom";
import API from "../api";

export default function PostForm() {
    const [title, setTitle] = useState("");
    const [content, setContent] = useState("");
    const navigate = useNavigate();
    const { id } = useParams();
    const isEdit = !!id;

    useEffect(() => {
        if (isEdit) loadPostData();
    }, [isEdit]);

    const loadPostData = async () => {
        try {
            const res = await API.get(`/posts/${id}`);
            const data = res.data.data ?? res.data;
            setTitle(data.title);
            setContent(data.content);
        } catch (err) {
            alert("Gagal memuat data post");
        }
    };

    const handleSubmit = async (e) => {
        e.preventDefault();

        try {
            if (isEdit) {
                await API.put(`/posts/${id}`, { title, content });
                alert("Post berhasil diperbarui!");
            } else {
                await API.post("/posts", { title, content });
                alert("Post berhasil ditambahkan!");
            }
            navigate("/");
        } catch (err) {
            alert("Aksi gagal. Pastikan sudah login.");
        }
    };

    return (
        <div className="max-w-2xl mx-auto p-8 rounded-xl"
            style={{
                background: "#111111",
                border: "1px solid #3f3f46"
            }}
        >
            <h2 className="text-3xl font-extrabold mb-6"
                style={{ color: "#e11d48" }}
            >
                {isEdit ? "Edit Post" : "Tambah Post"}
            </h2>

            <form onSubmit={handleSubmit} className="space-y-6">
                {/* INPUT TITLE */}
                <div>
                    <label className="block font-semibold mb-1"
                        style={{ color: "#e11d48" }}
                    >
                        Judul
                    </label>
                    <input
                        type="text"
                        value={title}
                        onChange={(e) => setTitle(e.target.value)}
                        required
                        className="w-full rounded-lg px-4 py-2"
                        style={{
                            background: "#18181b",
                            color: "#e4e4e7",
                            border: "1px solid #3f3f46"
                        }}
                    />
                </div>

                {/* INPUT CONTENT */}
                <div>
                    <label className="block font-semibold mb-1"
                        style={{ color: "#e11d48" }}
                    >
                        Konten
                    </label>
                    <textarea
                        rows="6"
                        value={content}
                        onChange={(e) => setContent(e.target.value)}
                        required
                        className="w-full rounded-lg px-4 py-2"
                        style={{
                            background: "#18181b",
                            color: "#e4e4e7",
                            border: "1px solid #3f3f46"
                        }}
                    />
                </div>

                {/* BUTTONS */}
                <div className="flex justify-end gap-3">
                    {/* CANCEL */}
                    <button
                        type="button"
                        onClick={() => navigate("/")}
                        className="px-5 py-2 rounded-lg"
                        style={{
                            background: "#6b7280",
                            color: "white",
                            fontWeight: "bold"
                        }}
                    >
                        Batal
                    </button>

                    {/* SUBMIT */}
                    <button
                        type="submit"
                        className="px-6 py-2 rounded-lg font-semibold"
                        style={{
                            background: "#b91c1c",
                            color: "white"
                        }}
                    >
                        {isEdit ? "Simpan Perubahan" : "Tambah Post"}
                    </button>
                </div>
            </form>
        </div>
    );
}
