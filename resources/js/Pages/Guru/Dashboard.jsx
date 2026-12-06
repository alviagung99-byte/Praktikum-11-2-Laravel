import { Link, router, usePage } from '@inertiajs/react';

export default function Dashboard({ data }) {
    const { flash } = usePage().props;
    const materi = [
        ['MTK-01', 'Bilangan Bulat', '2 hari lalu'],
        ['MTK-02', 'Persamaan Linear', '5 hari lalu'],
        ['MTK-03', 'Statistika Dasar', '1 minggu lalu'],
    ];

    function logout() {
        router.post('/logout');
    }

    return (
        <div className="dashboard-wrapper">
            <aside className="sidebar">
                <div className="sidebar-header">
                    <div className="sidebar-logo">
                        <span className="logo-icon">🎓</span>
                        <div><strong>SmartEdu</strong><small>Portal Guru</small></div>
                    </div>
                </div>
                <nav className="sidebar-nav">
                    <Link href="/guru/dashboard" className="active">🏠 Beranda</Link>
                    <button className="nav-btn">🏫 Kelas Saya</button>
                    <button className="nav-btn">📖 Materi</button>
                    <button className="nav-btn">📝 Soal Latihan</button>
                </nav>
                <div className="sidebar-footer">
                    <button type="button" className="logout-btn" onClick={logout}>🚪 Keluar</button>
                </div>
            </aside>

            <div className="main-content">
                <header className="topbar">
                    <h1 className="topbar-title">Dashboard Guru</h1>
                    <div className="topbar-user"><span className="user-avatar">GR</span></div>
                </header>
                <main className="page-content">
                    {flash?.error && <div className="status-error">{flash.error}</div>}
                    <h2 style={{ fontSize: '1.75rem', fontWeight: 800, marginBottom: '.5rem' }}>
                        Halo, {data.nama_guru}! 👋
                    </h2>
                    <p style={{ color: '#64748b', marginBottom: '2rem' }}>
                        Mata Pelajaran: <strong>{data.mata_pelajaran}</strong>
                    </p>

                    <div className="stat-grid">
                        <StatCard icon="🎒" label="Total Siswa" value={data.total_siswa} tone="blue" />
                        <StatCard icon="📖" label="Materi Dibuat" value={data.total_materi} tone="green" />
                        <StatCard icon="✏️" label="Soal Latihan" value={data.total_soal} tone="orange" />
                    </div>

                    <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr', gap: '1.25rem', marginTop: '1.5rem' }}>
                        <div className="card">
                            <h3 className="section-title">📖 Materi Terbaru</h3>
                            {materi.map(([kode, judul, waktu]) => (
                                <div key={kode} style={{ display: 'flex', alignItems: 'center', justifyContent: 'space-between', padding: '.75rem 0', borderBottom: '1px solid #f1f5f9' }}>
                                    <div>
                                        <strong style={{ fontSize: '.9rem' }}>{judul}</strong>
                                        <p style={{ fontSize: '.78rem', color: '#94a3b8', marginTop: '.15rem' }}>{kode} • {waktu}</p>
                                    </div>
                                    <span className="badge badge-blue">Aktif</span>
                                </div>
                            ))}
                        </div>
                        <div className="card">
                            <h3 className="section-title">✏️ Aksi Cepat</h3>
                            <div style={{ display: 'flex', flexDirection: 'column', gap: '.75rem' }}>
                                <button className="btn btn-primary" onClick={() => alert('Fitur tersedia di versi lengkap.')}>➕ Upload Materi Baru</button>
                                <button className="btn btn-outline" onClick={() => alert('Fitur tersedia di versi lengkap.')}>📝 Buat Soal Latihan</button>
                                <button className="btn" style={{ border: '1.5px solid #e2e8f0', color: '#475569' }}>📊 Lihat Nilai Siswa</button>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
    );
}

function StatCard({ icon, label, value, tone }) {
    return (
        <div className="stat-card">
            <div className={`stat-icon ${tone}`}>{icon}</div>
            <div>
                <div className="stat-label">{label}</div>
                <div className="stat-value">{value}</div>
            </div>
        </div>
    );
}
