<?php

namespace Tests\Feature;

use App\Models\Company;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SyncCompanyProfilesTest extends TestCase
{
    use RefreshDatabase;

    public function test_sync_command_updates_five_companies_from_sheet_without_altering_globalindo(): void
    {
        $this->seed();
        $globalindoBefore = Company::where('slug', 'globalindo')->firstOrFail()->getAttributes();

        $this->artisan('cms:sync-company-profiles', ['--dry-run' => true])->assertSuccessful();
        $this->assertTrue(Company::where('slug', 'maxtech')->firstOrFail()->is_demo);

        $this->artisan('cms:sync-company-profiles')->assertSuccessful();
        $this->artisan('cms:sync-company-profiles')->assertSuccessful();

        $this->assertSame($globalindoBefore, Company::where('slug', 'globalindo')->firstOrFail()->getAttributes());

        $maxtech = Company::where('slug', 'maxtech')->firstOrFail();
        $this->assertFalse($maxtech->is_demo);
        $this->assertSame('PT Maxtech Solution Indonesia', $maxtech->name);
        $this->assertSame('6281230169949', $maxtech->whatsapp);
        $this->assertSame('ptmaxtechsolutionindonesia@gmail.com', $maxtech->email);
        $this->assertNull($maxtech->map_query);
        $this->assertSame(4, $maxtech->products()->active()->count());
        $this->assertSame(0, $maxtech->processSteps()->active()->count());

        $multipack = Company::where('slug', 'multipack')->firstOrFail();
        $this->assertFalse($multipack->is_demo);
        $this->assertSame('images/multipack-building.jpg', $multipack->banner_path);
        $this->assertSame('(0343) 4503300', $multipack->phone);
        $this->assertSame('6282230436554', $multipack->whatsapp);
        $this->assertSame('-7.5925994,112.7682586', $multipack->map_query);
        $this->assertSame('https://www.instagram.com/multipack_thamrinjaya/', $multipack->site->social_links['instagram'] ?? null);
        $this->assertSame(5, $multipack->products()->active()->count());
        $this->assertSame(5, $multipack->processSteps()->active()->count());

        $sinarJaya = Company::where('slug', 'sinar-jaya')->firstOrFail();
        $this->assertNull($sinarJaya->phone);
        $this->assertSame('6281357893685', $sinarJaya->whatsapp);
        $this->assertSame(10, $sinarJaya->products()->active()->count());
        $this->assertSame(6, $sinarJaya->pillars()->active()->count());

        $topPrinting = Company::where('slug', 'top-printing')->firstOrFail();
        $this->assertSame('Top Printing Jaya', $topPrinting->name);
        $this->assertSame('https://www.tiktok.com/@topprintingjaya.id', $topPrinting->site->social_links['tiktok'] ?? null);
        $this->assertSame(8, $topPrinting->products()->active()->count());

        foreach (['maxtech', 'hte-rotopack', 'multipack', 'sinar-jaya', 'top-printing'] as $slug) {
            $company = Company::where('slug', $slug)->firstOrFail();
            $this->get(route('company.show', $slug))
                ->assertOk()
                ->assertSee($company->name)
                ->assertSee($company->email)
                ->assertDontSee('Konten contoh');
        }

        $this->get(route('company.show', 'multipack'))
            ->assertSee('400.000')
            ->assertSee('PT. Guntner Indonesia')
            ->assertSee('https://www.instagram.com/multipack_thamrinjaya/', false);
    }
}
