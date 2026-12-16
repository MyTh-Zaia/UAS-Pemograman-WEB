CREATE TABLE Anggota (
    id_anggota INT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    alamat VARCHAR(255),
    no_telp VARCHAR(15)
);

CREATE TABLE Buku (
    id_buku INT PRIMARY KEY,
    judul VARCHAR(100) NOT NULL,
    pengarang VARCHAR(100),
    penerbit VARCHAR(100),
    tahun_terbit YEAR,
    stock INT NOT NULL DEFAULT 0,
    CHECK (stock >= 0)
);

CREATE TABLE Peminjaman (
    id_peminjaman INT PRIMARY KEY,
    id_anggota INT NOT NULL,
    id_buku INT NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    tanggal_kembali DATE,
    FOREIGN KEY (id_anggota) REFERENCES Anggota(id_anggota) ON DELETE RESTRICT,
    FOREIGN KEY (id_buku) REFERENCES Buku(id_buku) ON DELETE RESTRICT
);