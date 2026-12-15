<?php

namespace Tests\Feature;

use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProdukCrudTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create(['username' => 'admin', 'password' => Hash::make('admin123')]);
    }

    private function dataValid(array $override = []): array
    {
        return array_merge([
            'id_produk' => 'PRD-900',
            'nama_produk' => 'Produk Uji',
            'kategori' => 'Makanan',
            'harga' => 12000,
            'deskripsi' => 'Deskripsi produk uji.',
            'gambar' => UploadedFile::fake()->image('produk.jpg', 200, 200),
        ], $override);
    }

    public function test_halaman_home_bisa_dibuka(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_tamu_tidak_bisa_masuk_dashboard(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/admin/produk')->assertRedirect('/login');
    }

    public function test_login_gagal_menampilkan_pesan_error(): void
    {
        $this->admin();

        $this->from('/login')
            ->post('/login', ['username' => 'admin', 'password' => 'salah'])
            ->assertRedirect('/login')
            ->assertSessionHas('error');

        $this->assertGuest();
    }

    public function test_login_berhasil_dan_logout(): void
    {
        $this->admin();

        $this->post('/login', ['username' => 'admin', 'password' => 'admin123'])
            ->assertRedirect('/admin/dashboard');
        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_password_tersimpan_dalam_bentuk_hash(): void
    {
        $user = $this->admin();

        $this->assertNotSame('admin123', $user->password);
        $this->assertTrue(Hash::check('admin123', $user->password));
    }

    public function test_admin_bisa_menambah_produk(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())
            ->post('/admin/produk', $this->dataValid())
            ->assertRedirect('/admin/produk')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('produks', ['id_produk' => 'PRD-900', 'nama_produk' => 'Produk Uji']);
    }

    public function test_data_tidak_valid_tidak_disimpan(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())
            ->post('/admin/produk', $this->dataValid(['nama_produk' => '', 'harga' => 'abc']))
            ->assertSessionHasErrors(['nama_produk', 'harga']);

        $this->assertDatabaseCount('produks', 0);
    }

    public function test_admin_bisa_mengubah_produk(): void
    {
        $produk = Produk::create([
            'id_produk' => 'PRD-901', 'nama_produk' => 'Lama', 'kategori' => 'Minuman',
            'harga' => 5000, 'deskripsi' => 'Lama',
        ]);

        $this->actingAs($this->admin())
            ->put("/admin/produk/{$produk->id}", [
                'id_produk' => 'PRD-901', 'nama_produk' => 'Baru', 'kategori' => 'Minuman',
                'harga' => 7000, 'deskripsi' => 'Baru',
            ])
            ->assertRedirect('/admin/produk');

        $this->assertDatabaseHas('produks', ['id' => $produk->id, 'nama_produk' => 'Baru', 'harga' => 7000]);
    }

    public function test_admin_bisa_menghapus_produk(): void
    {
        $produk = Produk::create([
            'id_produk' => 'PRD-902', 'nama_produk' => 'Hapus', 'kategori' => 'Jasa',
            'harga' => 1000, 'deskripsi' => 'Hapus',
        ]);

        $this->actingAs($this->admin())
            ->delete("/admin/produk/{$produk->id}")
            ->assertRedirect('/admin/produk');

        $this->assertDatabaseMissing('produks', ['id' => $produk->id]);
    }

    public function test_export_pdf_berhasil(): void
    {
        $response = $this->actingAs($this->admin())->get('/admin/produk/export/pdf');

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }
}
