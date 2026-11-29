@php
$content ??= app(\App\Actions\Cms\PublicContent::class);
$subsidiaryLayout = $site->company_id !== null;
$company ??= $site->company;
$contact ??= $site->resolvedContactDetails();
$contactEmail ??= (filter_var($contact['email'] ?? '', FILTER_VALIDATE_EMAIL) ? $contact['email'] : null);
$socialLinks ??= collect($site->social_links ?? [])->filter(fn ($url): bool => $url && preg_match('#^https?://#i', $url) && filter_var($url, FILTER_VALIDATE_URL));
$footerWhatsapp = ($subsidiaryLayout ? ($contact['whatsapp'] ?? null) : null) ?: config('contacts.whatsapp.0.number');

$logoPath = $site->logo_path;
if ($logoPath && $site->appearance() !== 'dark' && str_ends_with($logoPath, '-light.webp')) {
    $darkTwin = str_replace('-light.webp', '.webp', $logoPath);
    if (is_file(public_path($darkTwin))) {
        $logoPath = $darkTwin;
    }
}
$footerLogo = \App\Actions\Cms\MediaManager::url($logoPath) ?: (! $subsidiaryLayout ? asset('images/logo.webp') : null);
$isDefaultHoldingBrand = ! $subsidiaryLayout && $site->resolvedName() === 'PT Thamrin Jaya Group';

$footerCompanies = $content->companies();
$showcaseServices = \App\Models\Service::active()->orderBy('sort_order')->orderBy('id')->get(['slug', 'name'])
    ->filter(fn ($item): bool => (bool) config('showcase.'.$item->slug))
    ->map(fn ($item): array => ['label' => $item->name, 'url' => route('group.showcase', $item->slug)])
    ->values();

$footerProducts = $subsidiaryLayout && $company
    ? $company->products()->active()->orderBy('sort_order')->orderBy('id')->take(6)->get(['name'])
        ->map(fn ($item): array => ['label' => $item->name, 'url' => route('company.show', $company->slug).'#cluster-service-products'])
        ->values()
    : $showcaseServices;
if ($footerProducts->isEmpty()) {
    $footerProducts = $showcaseServices;
}

$groupPhones = ['+62 821-3146-4648', '+62 811-3473-996', '+62 821-4164-8128'];
$sitePhone = trim((string) ($contact['phone'] ?? ''));
$siteAddress = trim((string) ($contact['address'] ?? ''));
$waMessage = urlencode('Halo '.$site->resolvedName().', saya ingin bertanya lebih lanjut mengenai layanan Anda.');
@endphp
<footer class="tj-footer" style="--tj-art:url('{{ asset('images/ilustrasi-footer.svg') }}')">
  <div class="tj-panel tj-left">
    <div class="tj-content">
      @if($footerLogo)<img class="tj-logo" src="{{ $footerLogo }}" alt="{{ $site->logo_alt ?: $site->resolvedName() }}" loading="lazy" decoding="async">@endif
      <p class="tj-brand">@if($isDefaultHoldingBrand)Thamrin Jaya<small>Group</small>@else{{ $site->resolvedName() }}@endif</p>
      @if($site->footer_description)<p class="tj-tagline">{{ $site->footer_description }}</p>@endif
      @if($footerWhatsapp)<a class="tj-wa" href="https://wa.me/{{ $footerWhatsapp }}?text={{ $waMessage }}" target="_blank" rel="noopener noreferrer">Hubungi kami via WhatsApp <span aria-hidden="true">→</span></a>@endif
      @if($socialLinks->isNotEmpty())<div class="tj-social">@foreach($socialLinks as $label => $url)<a href="{{ $url }}" target="_blank" rel="noopener noreferrer">{{ ucfirst($label) }} <span aria-hidden="true">↗</span></a>@endforeach</div>@endif
      <p class="tj-copy">© {{ date('Y') }} {{ $site->copyright_text ?: $site->resolvedName() }}</p>
    </div>
    <div class="tj-art" role="img" aria-label="Ilustrasi kawasan industri {{ $site->resolvedName() }}"></div>
  </div>

  <div class="tj-panel tj-right">
    <div class="tj-content">
      <div class="tj-cols">
        @if(!empty($footerMenu))
        <nav aria-label="Navigasi footer">
          <h4>Jelajahi</h4>
          <div class="tj-menu">@include('portal.dynamic-menu', ['nodes' => $footerMenu])</div>
        </nav>
        @endif
        @if($footerProducts->isNotEmpty())
        <div>
          <h4>Produk</h4>
          <ul>@foreach($footerProducts as $item)<li><a href="{{ $item['url'] }}">{{ $item['label'] }}</a></li>@endforeach</ul>
        </div>
        @endif
        @if($footerCompanies->isNotEmpty())
        <div>
          <h4>Unit Usaha</h4>
          <ul>@foreach($footerCompanies as $unit)<li><a href="{{ route('company.show', $unit->slug) }}" @if($company?->id === $unit->id) class="is-current" aria-current="page" @endif>{{ $unit->short_name }}</a></li>@endforeach</ul>
        </div>
        @endif
      </div>
      @if(!$subsidiaryLayout)
      <div class="tj-phones">
        <span>Telepon</span>
        @foreach($groupPhones as $groupPhone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $groupPhone) }}">{{ $groupPhone }}</a>@endforeach
        @if($sitePhone && !in_array($sitePhone, $groupPhones, true))<a href="tel:{{ preg_replace('/[^0-9+]/', '', $sitePhone) }}">{{ $sitePhone }}</a>@endif
        @if($contactEmail)<a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>@endif
        @if($siteAddress)<p class="tj-address">{{ $siteAddress }}</p>@endif
      </div>
      @elseif($sitePhone || $contactEmail || $siteAddress)
      <div class="tj-phones">
        <span>Kontak</span>
        @if($sitePhone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $sitePhone) }}">{{ $sitePhone }}</a>@endif
        @if($contactEmail)<a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>@endif
        @if($siteAddress)<p class="tj-address">{{ $siteAddress }}</p>@endif
      </div>
      @endif
    </div>
    <div class="tj-art" aria-hidden="true"></div>
  </div>
</footer>
