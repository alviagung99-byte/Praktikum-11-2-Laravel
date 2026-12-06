import { router, useForm, usePage } from '@inertiajs/react';
import { useState } from 'react';

export default function Pengguna({ pengguna }) {
    const { flash, errors } = usePage().props;
    const [editingId, setEditingId] = useState(null);
    const form = useForm({
        id: '',
        nama: '',
        email: '',
        password: '',
        role: 'Siswa',
    });

    function resetForm() {
        setEditingId(null);
        form.reset();
    }

    function editPengguna(user) {
        setEditingId(user.id);
        form.setData({
            id: user.id,
            nama: user.nama,
            email: user.email,
            password: '',
            role: user.role,
        });
    }

    function submit(event) {
        event.preventDefault();

        if (editingId) {
            form.put(`/staff-tu/pengguna/${editingId}`, {
                preserveScroll: true,
                onSuccess: resetForm,
            });
            return;
        }

        form.post('/staff-tu/pengguna/tambah', {
            preserveScroll: true,
            onSuccess: resetForm,
        });
    }

    function destroyPengguna(id) {
        if (!window.confirm('Hapus pengguna ini?')) {
            return;
        }

        router.delete(`/staff-tu/pengguna/${id}`, { preserveScroll: true });
    }

    function logout() {
        router.post('/logout');
    }

    return (
        <div className="dashboard-wrapper">
            <aside className="sidebar">
                <div className="sidebar-header">
                    <div className="sidebar-logo">
                        <span className="logo-icon">🎓</span>
                        <div><strong>SmartEdu</strong><small>Portal Staff TU</small></div>
                    </div>
                </div>
                <nav className="sidebar-nav">
                    <a href="/staff-tu/dashboard">🏠 Beranda</a>
                    <a href="/staff-tu/pengguna" className="active">👥 Manajemen Pengguna</a>
                    <a href="/staff-tu/kelas">🏫 Manajemen Kelas</a>
                    <a href="/staff-tu/mapel">📚 Manajemen Mapel</a>
                </nav>
                <div className="sidebar-footer">
                    <button type="button" className="logout-btn" onClick={logout}>🚪 Keluar</button>
                </div>
            </aside>

            <div className="main-content">
                <header className="topbar">
                    <h1 className="topbar-title">Manajemen Pengguna</h1>
                </header>
                <main className="page-content">
                    {flash?.success && <div className="status-success">{flash.success}</div>}
                    {flash?.error && <div className="status-error">{flash.error}</div>}

                    <div style={{ display: 'grid', gridTemplateColumns: 'minmax(260px, 360px) 1fr', gap: '1.25rem' }}>
                        <div className="card">
                            <h3 className="section-title">{editingId ? '✏️ Edit Pengguna' : '➕ Tambah Pengguna'}</h3>
                            <form onSubmit={submit}>
                                <FormField label="ID / NIP / NISN" error={errors.id}>
                                    <input className="form-control" value={form.data.id} onChange={(event) => form.setData('id', event.target.value)} required />
                                </FormField>
                                <FormField label="Nama Lengkap" error={errors.nama}>
                                    <input className="form-control" value={form.data.nama} onChange={(event) => form.setData('nama', event.target.value)} required />
                                </FormField>
                                <FormField label="Email" error={errors.email}>
                                    <input type="email" className="form-control" value={form.data.email} onChange={(event) => form.setData('email', event.target.value)} required />
                                </FormField>
                                <FormField label={editingId ? 'Password Baru (opsional)' : 'Password'} error={errors.password}>
                                    <input type="password" className="form-control" value={form.data.password} onChange={(event) => form.setData('password', event.target.value)} required={!editingId} />
                                </FormField>
                                <FormField label="Role" error={errors.role}>
                                    <select className="form-control" value={form.data.role} onChange={(event) => form.setData('role', event.target.value)} required>
                                        <option value="Staff TU">Staff TU</option>
                                        <option value="Guru">Guru</option>
                                        <option value="Siswa">Siswa</option>
                                        <option value="Orang Tua">Orang Tua</option>
                                    </select>
                                </FormField>
                                <div style={{ display: 'flex', gap: '.75rem' }}>
                                    <button type="submit" className="btn btn-primary" disabled={form.processing}>
                                        {form.processing ? 'Memproses...' : 'Simpan'}
                                    </button>
                                    {editingId && (
                                        <button type="button" className="btn btn-outline" onClick={resetForm}>Batal</button>
                                    )}
                                </div>
                            </form>
                        </div>

                        <div className="card">
                            <h3 className="section-title">Daftar Pengguna</h3>
                            <div className="table-wrap">
                                <table>
                                    <thead>
                                        <tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th><th>Aksi</th></tr>
                                    </thead>
                                    <tbody>
                                        {pengguna.map((user) => (
                                            <tr key={user.id}>
                                                <td><code>{user.id}</code></td>
                                                <td><strong>{user.nama}</strong></td>
                                                <td>{user.email}</td>
                                                <td><span className="badge badge-blue">{user.role}</span></td>
                                                <td>
                                                    <button type="button" className="table-action edit" onClick={() => editPengguna(user)}>Edit</button>
                                                    <button type="button" className="table-action delete" onClick={() => destroyPengguna(user.id)}>Hapus</button>
                                                </td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
    );
}

function FormField({ label, error, children }) {
    return (
        <div className="form-group">
            <label className="form-label">{label}</label>
            {children}
            {error && <div className="field-error">{error}</div>}
        </div>
    );
}
