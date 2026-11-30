package org.example;

import javax.swing.*;
import java.awt.*;
import java.util.ArrayList;

// 1. PENERAPAN OOP: Class Blueprint untuk objek Barang
class Barang {
    private String nama;
    private double harga;
    private int jumlah;

    public Barang(String nama, double harga, int jumlah) {
        this.nama = nama;
        this.harga = harga;
        this.jumlah = jumlah;
    }

    public String getNama() {
        return nama;
    }

    public double getHarga() {
        return harga;
    }

    public int getJumlah() {
        return jumlah;
    }

    public double getSubtotal() {
        return harga * jumlah;
    }
}

// 2. PENERAPAN GUI & INHERITANCE (OOP): Nama class disesuaikan menjadi Main
public class Main extends JFrame {
    private JTextField txtNama, txtHarga, txtJumlah;
    private JTextArea areaStruk;
    private JLabel lblTotal;

    private ArrayList<Barang> daftarBelanja = new ArrayList<>();

    public Main() {
        setTitle("Program Kasir Sederhana - Kelompok 43");
        setSize(450, 500);
        setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
        setLocationRelativeTo(null);
        setLayout(new BorderLayout(10, 10));

        JPanel panelInput = new JPanel(new GridLayout(4, 2, 5, 5));
        panelInput.setBorder(BorderFactory.createEmptyBorder(10, 10, 10, 10));

        panelInput.add(new JLabel("Nama Barang:"));
        txtNama = new JTextField();
        panelInput.add(txtNama);

        panelInput.add(new JLabel("Harga Satuan (Rp):"));
        txtHarga = new JTextField();
        panelInput.add(txtHarga);

        panelInput.add(new JLabel("Jumlah Beli:"));
        txtJumlah = new JTextField();
        panelInput.add(txtJumlah);

        JButton btnTambah = new JButton("Tambah ke Keranjang");
        JButton btnReset = new JButton("Reset Transaksi");
        panelInput.add(btnTambah);
        panelInput.add(btnReset);

        add(panelInput, BorderLayout.NORTH);

        areaStruk = new JTextArea();
        areaStruk.setEditable(false);
        areaStruk.setFont(new Font("Monospaced", Font.PLAIN, 12));
        add(new JScrollPane(areaStruk), BorderLayout.CENTER);

        JPanel panelBawah = new JPanel(new FlowLayout(FlowLayout.RIGHT));
        lblTotal = new JLabel("Total Bayar: Rp 0");
        lblTotal.setFont(new Font("Arial", Font.BOLD, 16));
        panelBawah.add(lblTotal);
        add(panelBawah, BorderLayout.SOUTH);

        btnTambah.addActionListener(e -> prosesTambahBarang());
        btnReset.addActionListener(e -> resetTransaksi());
    }

    // 3. PENERAPAN METHOD & PENGONDISIAN
    private void prosesTambahBarang() {
        String nama = txtNama.getText().trim();
        String hargaStr = txtHarga.getText().trim();
        String jumlahStr = txtJumlah.getText().trim();

        if (nama.isEmpty() || hargaStr.isEmpty() || jumlahStr.isEmpty()) {
            JOptionPane.showMessageDialog(this, "Semua kolom harus diisi!", "Peringatan", JOptionPane.WARNING_MESSAGE);
            return;
        }

        try {
            double harga = Double.parseDouble(hargaStr);
            int jumlah = Integer.parseInt(jumlahStr);

            if (harga <= 0 || jumlah <= 0) {
                JOptionPane.showMessageDialog(this, "Harga dan jumlah harus lebih dari 0!", "Error", JOptionPane.ERROR_MESSAGE);
                return;
            }

            Barang barangBaru = new Barang(nama, harga, jumlah);
            daftarBelanja.add(barangBaru);

            perbaruiTampilanStruk();
            bersihkanInput();

        } catch (NumberFormatException ex) {
            JOptionPane.showMessageDialog(this, "Harga dan Jumlah harus berupa angka valid!", "Error Format", JOptionPane.ERROR_MESSAGE);
        }
    }

    // 4. PENERAPAN PERULANGAN & FUNCTION
    private void perbaruiTampilanStruk() {
        StringBuilder struk = new StringBuilder();
        struk.append("==========================================\n");
        struk.append("            STRUK BELANJA ANDA            \n");
        struk.append("==========================================\n");

        double totalKotor = 0;

        for (Barang b : daftarBelanja) {
            struk.append(String.format("%-15s %2dx Rp%-8.0f = Rp%.0f\n",
                    b.getNama(), b.getJumlah(), b.getHarga(), b.getSubtotal()));
            totalKotor += b.getSubtotal();
        }

        double totalAkhir = hitungTotalSetelahDiskon(totalKotor);

        struk.append("------------------------------------------\n");
        struk.append(String.format("Subtotal       : Rp %.0f\n", totalKotor));

        if (totalKotor >= 100000) {
            struk.append("Diskon (10%)   : DITERAPKAN\n");
        } else {
            struk.append("Diskon (10%)   : Belanja min. Rp100.000\n");
        }
        struk.append("==========================================\n");

        areaStruk.setText(struk.toString());
        lblTotal.setText(String.format("Total Bayar: Rp %.0f", totalAkhir));
    }

    private double hitungTotalSetelahDiskon(double total) {
        if (total >= 100000) {
            return total - (total * 0.10);
        }
        return total;
    }

    private void bersihkanInput() {
        txtNama.setText("");
        txtHarga.setText("");
        txtJumlah.setText("");
        txtNama.requestFocus();
    }

    private void resetTransaksi() {
        daftarBelanja.clear();
        areaStruk.setText("");
        lblTotal.setText("Total Bayar: Rp 0");
        bersihkanInput();
    }

    public static void main(String[] args) {
        SwingUtilities.invokeLater(() -> {
            new Main().setVisible(true);
        });
    }
}
