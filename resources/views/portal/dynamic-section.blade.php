@if($subsidiaryLayout && $section->type === 'group')
@include('portal.subsidiary-group')
@elseif(in_array($section->type, ['gateway', 'group'], true))
@include('portal.gateway-journey')
@elseif($section->type === 'carousel' && $heroSection?->is($section))
@include('portal.hero')
@elseif($subsidiaryLayout && $section->type === 'services' && $page->slug !== 'home')
{{-- Globalindo shows services once ("Our Service" on Home); this keeps only the menu anchors for each service. --}}
<div id="{{ $sectionAnchor }}" class="gx-anchors" aria-hidden="true">@foreach($records as $service)<span id="{{ $sectionAnchor }}-service-{{ $service->id }}"></span>@endforeach</div>
@else
<section @class(['cms-section', 'cms-section-'.$section->type, 'cms-band' => $band]) id="{{ $sectionAnchor }}">
<div class="shell">
@if($preview && !$section->is_active)<p class="demo-note">Section nonaktif</p>@endif
@if($section->title || $section->subtitle)<div class="cms-section-head">@if($section->title)<h2>{{ $section->title }}</h2>@endif @if($section->subtitle && !($section->type === 'map' && $section->subtitle === \App\Actions\Cms\GlobalindoPilot::DEMO_MAP_SUBTITLE && !$content->demoMapPlaceholder($section, $site)))<p>{{ $section->subtitle }}</p>@endif</div>@endif
@if($subsidiaryLayout && $section->type === 'clients' && $records->isNotEmpty())
@php
$gxRows = $records->count() >= 6 ? 2 : 1;
$gxReps = max(1, (int) ceil(8 / $records->count()));
@endphp
<div class="gp-items gp-items-clients gx-marquee">
@for($row = 0; $row < $gxRows; $row++)
<div @class(['gx-marquee-row', 'is-reverse' => $row % 2 === 1])><div class="gx-marquee-track">
@for($copy = 0; $copy < 2; $copy++)
<ul class="gx-marquee-set" @if($copy === 1 || $row === 1) aria-hidden="true" @endif>
@for($rep = 0; $rep < $gxReps; $rep++)
@foreach($row === 1 ? $records->reverse() : $records as $item)
@php($gxLogo = \App\Actions\Cms\MediaManager::url($item->image_path))
@php($gxHref = $content->link($item->link_url, $page, $preview))
<li class="gx-logo{{ $gxLogo ? ' has-logo' : '' }}">
@if($gxHref)<a href="{{ $gxHref }}" @if($copy === 1) tabindex="-1" @endif>@endif
@if($gxLogo)<img src="{{ $gxLogo }}" alt="{{ $item->image_alt ?: $item->title }}" loading="lazy">@else<span class="gx-logo-mark" aria-hidden="true">+</span><span class="gx-logo-note">Logo belum tersedia</span>@endif
<span class="gx-logo-name">{{ $item->title }}</span>
@if($gxHref)</a>@endif
</li>
@endforeach
@endfor
</ul>
@endfor
</div></div>
@endfor
</div>
@elseif($subsidiaryLayout && in_array($section->type, ['clients', 'capacity', 'csr', 'vision_mission', 'certifications'], true))
@include('portal.subsidiary-items')
@else
@switch($section->type)
@case('about') @case('history')
@php($narrative = $content->narrative($section, $site))
@if($subsidiaryLayout && $section->type === 'about')
@php($gxSector = preg_split('/\s*&\s*/', (string) $company?->sector))
<h3 class="gx-about-heading">Mengenal {{ $company?->short_name }}, mitra {{ Str::lower((string) $company?->sector) }} Anda</h3>
<div @class(['gx-about', 'no-photo' => ! \App\Actions\Cms\MediaManager::url($narrative['image'])])>
<article class="gx-about-copy"><p class="cms-statement cms-copy">{{ $narrative['body'] }}</p>
<div class="gx-chips">@foreach($gxSector as $chip)@if($chip)<span>{{ $chip }}</span>@endif @endforeach</div>
<a class="button" href="#cluster-about-us">Selengkapnya <span aria-hidden="true">→</span></a></article>
@if($image = \App\Actions\Cms\MediaManager::url($narrative['image']))<div class="gx-about-photo"><img src="{{ $image }}" alt="{{ $company?->name ?? $section->image_alt }}" loading="lazy"></div>@endif
<aside class="gx-about-brand"><strong>{{ $company?->short_name }}</strong><span>{{ $company?->sector }}</span></aside>
</div>
@break
@endif
<div @class(['cms-about', 'has-image' => filled($narrative['image'])])>
@if($image = \App\Actions\Cms\MediaManager::url($narrative['image']))<img class="cms-about-image" src="{{ $image }}" alt="{{ $company?->name ?? $section->image_alt }}" loading="lazy">@endif
<div><p class="cms-statement cms-copy">{{ $narrative['body'] }}</p>
@if(!$company && ($link = $content->link($section->button_url, $page, $preview)))<a class="button" href="{{ $link }}">{{ $section->button_label }}</a>@endif</div></div>
@break
@case('products')
<div data-catalog><label class="filter-label">Kategori<select data-product-filter><option value="all">Semua kategori</option>@foreach($records->pluck('category')->unique() as $category)<option value="{{ $category }}">{{ $category }}</option>@endforeach</select></label>
@if($subsidiaryLayout)<div class="gp-carousel-controls gx-catalog-controls" data-catalog-controls hidden><button type="button" class="gp-carousel-button" data-carousel-prev aria-label="Produk sebelumnya">←</button><button type="button" class="gp-carousel-button" data-carousel-next aria-label="Produk berikutnya">→</button></div>@endif
<div @class(['cms-cards', 'gx-product-track' => $subsidiaryLayout]) @if($subsidiaryLayout) data-catalog-track @endif>@foreach($records as $product)<article class="cms-card" data-category="{{ $product->category }}">@php($image = \App\Actions\Cms\MediaManager::url($product->image_path)) @php($illustration = !$image && $company && in_array($company->illustration, ['boxes', 'carton', 'pouch', 'machine', 'rolls', 'print'], true) ? asset('images/'.$company->illustration.'.svg') : null) @if($image)<img src="{{ $image }}" alt="{{ $product->name }}" loading="lazy">@elseif($subsidiaryLayout)<div class="gx-prod-dummy"><img src="{{ asset('images/products/'.(config('subsidiary_visuals.'.($company?->slug ?? ''), config('subsidiary_visuals.default')))[$loop->index % 4].'.webp') }}" alt="" loading="lazy"><span>Foto belum tersedia</span></div>@elseif($illustration)<div class="cms-media-fallback"><img src="{{ $illustration }}" alt="Ilustrasi bidang {{ $company->sector }}" loading="lazy"><span>Ilustrasi bidang</span></div>@endif<span class="cms-kicker">{{ $product->category }}</span><h3>{{ $product->name }}</h3>@if($subsidiaryLayout)@if($product->description)<p class="gx-prod-desc">{{ Str::limit($product->description, 64) }}</p>@endif<div class="gx-prod-actions"><button type="button" class="cms-link" data-open-dialog="product-{{ $section->id }}-{{ $product->id }}">Detail</button>@if($askUrl = $footerWhatsapp ? 'https://wa.me/'.$footerWhatsapp.'?text='.urlencode('Halo '.$site->resolvedName().', saya tertarik dengan produk '.$product->name.'.') : $content->link('#contact', $page, $preview))<a class="gx-prod-ask" href="{{ $askUrl }}" @if($footerWhatsapp) target="_blank" rel="noopener noreferrer" @endif>Tanya</a>@endif</div>@else<button type="button" class="cms-link" data-open-dialog="product-{{ $section->id }}-{{ $product->id }}">Lihat detail <span aria-hidden="true">›</span></button>@endif<dialog class="preview-dialog" id="product-{{ $section->id }}-{{ $product->id }}" aria-label="{{ $product->name }}"><button class="dialog-close" data-close-dialog aria-label="Tutup">×</button><div class="preview-content">@if($subsidiaryLayout && $image)<img class="gp-product-detail-image" src="{{ $image }}" alt="{{ $product->name }}" loading="lazy">@endif<span class="cms-kicker">{{ $product->category }}</span><h2>{{ $product->name }}</h2><p class="cms-copy">{{ $product->description }}</p><h3>Spesifikasi</h3><p class="cms-copy">{{ $product->specifications }}</p>@if($contactUrl = $content->link('#contact', $page, $preview))<a class="button" href="{{ $contactUrl }}">Tanyakan produk <span aria-hidden="true">→</span></a>@endif</div></dialog></article>@endforeach</div></div>
@break
@case('pillars') @case('process')
<ol class="cms-cards">@foreach($records as $record)<li class="cms-card">
@if($section->type === 'process' && $subsidiaryLayout)
@if($image = \App\Actions\Cms\MediaManager::url($record->image_path))<img src="{{ $image }}" alt="{{ $record->image_alt ?: $record->title }}" loading="lazy">@endif
@if($company?->is_demo || Str::contains(Str::lower($record->description), ['contoh', 'dapat disesuaikan']))<p class="demo-note">Contoh proses, belum diverifikasi sebagai proses resmi.</p>@endif
@endif
@if($subsidiaryLayout && $section->type === 'process')<svg class="cms-process-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="5" cy="12" r="2"/><circle cx="12" cy="5" r="2"/><circle cx="19" cy="12" r="2"/><circle cx="12" cy="19" r="2"/><path d="m6.5 10.5 4-4M13.5 6.5l4 4m0 3-4 4m-3 0-4-4"/></svg>@endif
<span class="cms-number">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><h3>{{ $record->title }}</h3><p class="cms-copy">{{ $record->description }}</p></li>@endforeach</ol>
@break
@case('services')
@if($subsidiaryLayout)
<div @class(['gx-services', 'is-few' => $records->count() < 3])>
@foreach($records as $service)@php($gxImg = \App\Actions\Cms\MediaManager::url($service->image_path))
<article class="gx-service" id="{{ $sectionAnchor }}-service-{{ $service->id }}">
<div class="gx-service-media">@if($gxImg)<img src="{{ $gxImg }}" alt="{{ $service->name }}" loading="lazy">@else<img class="is-dummy" src="{{ asset('images/products/'.(config('subsidiary_visuals.'.($company?->slug ?? ''), config('subsidiary_visuals.default')))[$loop->index % 4].'.webp') }}" alt="" loading="lazy"><span class="gx-tag">Foto belum tersedia</span>@endif</div>
<div class="gx-service-body"><span class="gx-tag is-solid">{{ $company?->sector }}</span><h3>{{ $service->name }}</h3>@if($service->description)<p class="cms-copy">{{ $service->description }}</p>@endif
@if($footerWhatsapp)<a class="button cms-service-wa" href="https://wa.me/{{ $footerWhatsapp }}?text={{ urlencode('Halo '.$site->resolvedName().', saya tertarik dengan layanan '.$service->name.'. Mohon informasinya.') }}" target="_blank" rel="noopener noreferrer">Tanya via WhatsApp <span aria-hidden="true">↗</span></a>@endif</div>
</article>@endforeach
</div>
@break
@endif
<div class="cms-slides cms-slides-services">@foreach($records as $service)<article class="cms-card" id="{{ $sectionAnchor }}-service-{{ $service->id }}">@php($image = \App\Actions\Cms\MediaManager::url($service->image_path)) @php($illustration = !$image && $company && in_array($company->illustration, ['boxes', 'carton', 'pouch', 'machine', 'rolls', 'print'], true) ? asset('images/'.$company->illustration.'.svg') : null) @if($image)<img src="{{ $image }}" alt="{{ $service->name }}" loading="lazy">@elseif($subsidiaryLayout)<div class="gp-placeholder gp-catalog-placeholder"><span aria-hidden="true">▧</span><span>Foto belum tersedia</span></div>@elseif($illustration)<div class="cms-media-fallback"><img src="{{ $illustration }}" alt="Ilustrasi bidang {{ $company->sector }}" loading="lazy"><span>Ilustrasi bidang</span></div>@endif<h3>{{ $service->name }}</h3>@if($service->description)<p class="cms-copy">{{ $service->description }}</p>@endif
@if($subsidiaryLayout)@if($footerWhatsapp)<a class="button cms-service-wa" href="https://wa.me/{{ $footerWhatsapp }}?text={{ urlencode('Halo '.$site->resolvedName().', saya tertarik dengan layanan '.$service->name.'. Mohon informasinya.') }}" target="_blank" rel="noopener noreferrer">Tanya via WhatsApp <span aria-hidden="true">↗</span></a>@endif
@else<div class="cms-links">@foreach($service->companies as $unit)<a class="cms-link" href="{{ route('company.show', $unit->slug) }}">{{ $unit->short_name }} <span aria-hidden="true">›</span></a>@endforeach</div>@endif
</article>@endforeach</div>
@break
@case('map')
@if(!empty($contact['map_query']))<div class="map-container"><iframe title="Lokasi {{ $site->resolvedName() }}" src="https://maps.google.com/maps?q={{ rawurlencode($contact['map_query']) }}&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
@elseif($content->demoMapPlaceholder($section, $site))<div class="cms-card gp-map-placeholder"><p>Placeholder peta, bukan lokasi Globalindo.</p><p>Lokasi perusahaan belum ditentukan. Peta akan muncul setelah lokasi resmi diisi melalui CMS.</p></div>@endif
@break
@case('contact')
@include('portal.dynamic-contact')
@break
@default
<div class="{{ $section->type === 'carousel' ? 'cms-slides' : 'cms-cards' }}">@foreach($records as $item)<article class="cms-card">@if($preview && !$item->is_active)<span class="demo-note">Item nonaktif</span>@endif
@if($image = \App\Actions\Cms\MediaManager::url($item->image_path))<img src="{{ $image }}" alt="{{ $item->image_alt ?: $item->title }}" loading="lazy">@endif
@if($section->type === 'vision_mission')<span class="cms-kicker">{{ $item->key === 'vision' ? 'Visi' : 'Misi' }}</span>@endif
<h3>{{ $item->title }}</h3>@if($item->subtitle)<p>{{ $item->subtitle }}</p>@endif
@if($section->type === 'capacity')@php($capacityIcon = match($item->settings['icon'] ?? null) { 'factory' => '▦', 'quality' => '✓', 'clock' => '◷', 'price' => '¤', 'leaf' => '❧', 'award' => '★', default => null })<strong class="cms-figure">@if($capacityIcon)<span class="cms-capacity-icon" aria-hidden="true">{{ $capacityIcon }}</span>@endif{{ $item->value }} {{ $item->unit }}</strong>@endif
@if($item->body)<p class="cms-copy">{{ $item->body }}</p>@endif
@if($item->occurred_on)<time datetime="{{ $item->occurred_on->format('Y-m-d') }}">{{ $item->occurred_on->format('d M Y') }}</time>@endif
@if($section->type === 'certifications')<p>{{ $item->settings['issuer'] ?? '' }}</p>@if($pdf = \App\Actions\Cms\MediaManager::url($item->file_path))<a class="cms-link" href="{{ $pdf }}" target="_blank" rel="noopener noreferrer">Lihat sertifikat PDF ↗</a>@endif @endif
@if($link = $content->link($item->link_url, $page, $preview))<a class="cms-link" href="{{ $link }}">{{ $item->link_label ?: 'Selengkapnya' }} <span aria-hidden="true">›</span></a>@endif</article>@endforeach</div>
@endswitch
@endif
</div>
</section>
@endif
@if($subsidiaryLayout && $section->type === 'capacity')
@php($gxBannerImg = \App\Actions\Cms\MediaManager::url($company?->banner_path))
<section class="gx-banner" aria-label="Ajakan bekerja sama"><div class="shell"><div class="gx-banner-box" @if($gxBannerImg) style="--gx-bg:url('{{ $gxBannerImg }}')" @endif>
<p class="gx-eyebrow">{{ $company?->short_name }}</p><h2>Mari wujudkan kebutuhan Anda bersama {{ $company?->short_name }}</h2>
<a class="button" href="{{ $footerWhatsapp ? 'https://wa.me/'.$footerWhatsapp.'?text='.urlencode('Halo '.$site->resolvedName().', saya ingin berdiskusi mengenai kebutuhan Anda.') : '#cluster-contact' }}" @if($footerWhatsapp) target="_blank" rel="noopener noreferrer" @endif>Hubungi kami <span aria-hidden="true">→</span></a>
</div></div></section>
@endif
