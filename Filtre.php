<section class="ribbon-filter" id="filterBar" aria-hidden="false">
  <form id="reservation-filters" class="container">

    <div class="rf-row">

      <!-- Prix -->
      <div class="rf-field">
        <span class="rf-label"><i class="fa fa-dollar-sign"></i> Prix</span>
        <div class="rf-inline">
          <input type="number" name="price_min" class="rf-input" min="0" placeholder="Min"
            value="<?= $_GET['price_min'] ?? '' ?>">
          <span class="rf-sep">–</span>
          <input type="number" name="price_max" class="rf-input" min="0" placeholder="Max"
            value="<?= $_GET['price_max'] ?? '' ?>">
        </div>
      </div>

      <!-- Type -->
      <div class="rf-field">
        <span class="rf-label"><i class="fa fa-door-open"></i> Type</span>
        <select name="type" class="rf-select">
          <option value="">Tous</option>
          <option value="Appartment"   <?= (($_GET['type'] ?? '') === 'Appartment') ? 'selected' : '' ?>>Appartment</option>
          <option value="Luxury Villa" <?= (($_GET['type'] ?? '') === 'Luxury Villa') ? 'selected' : '' ?>>Luxury Villa</option>
          <option value="Penthouse"    <?= (($_GET['type'] ?? '') === 'Penthouse') ? 'selected' : '' ?>>Penthouse</option>
          <option value="Modern Condo" <?= (($_GET['type'] ?? '') === 'Modern Condo') ? 'selected' : '' ?>>Modern Condo</option>
        </select>
      </div>

      <!-- Disponibilité -->
      <div class="rf-field">
        <span class="rf-label"><i class="fa fa-check-circle"></i> Disponibilité</span>
        <select name="disponibilite" class="rf-select">
          <option value="">Toutes</option>
          <option value="1" <?= (($_GET['disponibilite'] ?? '') === '1') ? 'selected' : '' ?>>Disponible</option>
          <option value="0" <?= (($_GET['disponibilite'] ?? '') === '0') ? 'selected' : '' ?>>Non disponible</option>
        </select>
      </div>

      <!-- Actions -->
      <div class="rf-actions">
        <button class="rf-btn rf-btn-apply" type="submit"><i class="fa fa-check"></i> Filtrer</button>
        <button class="rf-btn rf-btn-reset" type="reset"><i class="fa fa-rotate-left"></i> Reset</button>
        <button class="rf-btn rf-btn-adv" type="button" id="toggle-advanced" aria-expanded="false" title="Plus d’options">
          <i class="fa fa-sliders"></i>
        </button>
      </div>

    </div>

    <!-- ===== Options avancées ===== -->
    <div class="rf-advanced collapsed" id="rfAdvanced">

      <div class="row g-2">

        <!-- Date -->
        <div class="col-12 col-md-4">
          <span class="rf-subtitle">Date disponible</span>
          <input type="date" name="date_dispo"
            class="rf-input" value="<?= $_GET['date_dispo'] ?? '' ?>" style="width:100%;">
        </div>

        <!-- Services -->
        <div class="col-12 col-md-8">
          <span class="rf-subtitle">Services</span>
          <input type="text" name="services"
            class="rf-input" placeholder="Ex : WiFi, TV..."
            value="<?= $_GET['services'] ?? '' ?>" style="width:100%;">
        </div>

      </div>
    </div>

  </form>
</section>

<script>
(function(){
  const bar = document.getElementById('filterBar');
  const adv = document.getElementById('rfAdvanced');
  const advBtn = document.getElementById('toggle-advanced');
  const form = document.getElementById('reservation-filters');

  // --- Toggle avancé ---
  advBtn.addEventListener('click', ()=>{
    const isCollapsed = adv.classList.contains('collapsed');
    adv.classList.toggle('collapsed');
    advBtn.setAttribute('aria-expanded', String(!isCollapsed));
    bar.style.maxHeight = isCollapsed ? (bar.scrollHeight + "px") : "none";
  });

  // --- Submit -> URL ---
  form.addEventListener('submit', e=>{
    e.preventDefault();
    const fd = new FormData(form);
    const url = new URL(location.href);

    const fields = ['price_min','price_max','type','disponibilite','date_dispo','services'];

    // Reset previous params
    fields.forEach(k=>url.searchParams.delete(k));

    // Add filled params
    fields.forEach(k=>{
      const v = fd.get(k);
      if(v) url.searchParams.set(k,v);
    });

    // Update URL
    history.replaceState({},'',url);
    location.href = url;
  });

  // --- Reset -> clean URL ---
  form.addEventListener('reset', ()=>{
    setTimeout(()=>{
      const url = new URL(location.href);
      ['price_min','price_max','type','disponibilite','date_dispo','services'].forEach(k=>url.searchParams.delete(k));
      history.replaceState({},'',url);
      location.href = url;
    },0);
  });

})();
</script>


<!-- ===== Styles: Ribbon compact + inputs soulignés + chips ===== -->
<style>
  :root{
    --ink:#1a1a1a;
    --muted:#6b7280;
    --line:#e5e7eb;

    /* ORANGE PREMIUM */
    --brand:#ff6f3c;
    --brand-2:#ff853f;
    --brand-bg:#fff7f3;
    --ring:rgba(255,111,60,.25);
  }

  /* Ribbon Filter */
  .ribbon-filter{
    background:linear-gradient(180deg,#fff, var(--brand-bg));
    border:1px solid var(--line);
    border-left:4px solid var(--brand);
    border-radius:14px;
    margin:18px auto 40px;
    padding:10px 0 14px;
    box-shadow:0 8px 30px rgba(255,111,60,.15);
    overflow:hidden;
    transition:max-height .3s ease, margin .2s ease, padding .2s ease, box-shadow .2s ease, border-color .2s ease;
  }
  .ribbon-filter.collapsed{
    max-height:0;
    margin:0 !important;
    padding-top:0 !important;
    padding-bottom:0 !important;
    box-shadow:none;
    border-color:transparent;
  }

  .rf-row{
    display:flex;
    flex-wrap:wrap;
    gap:16px;
    align-items:flex-end;
    padding:10px 16px;
  }
  .rf-field{ min-width:220px; display:flex; flex-direction:column; gap:6px; }

  .rf-label{
    font-weight:700; 
    color:var(--ink);
    font-size:.92rem;
    display:flex; 
    gap:8px; 
    align-items:center;
  }

  .rf-inline{ display:flex; gap:10px; align-items:center; }
  .rf-sep{ color:#a8a8a8; }

  /* Inputs soulignés Orange */
  .rf-input{
    border:none;
    border-bottom:2px solid var(--line);
    background:transparent;
    padding:7px 3px;
    font-size:15px;
    transition:all .2s ease;
  }
  .rf-input:focus{
    outline:none;
    border-bottom-color:var(--brand);
    box-shadow:0 6px 0 -4px var(--ring);
  }

  /* Select Orange */
  .rf-select{
    width:100%;
    height:44px;
    border:1px solid var(--line);
    border-radius:12px;
    padding:0 12px;
    background:#fff;
    transition:border-color .2s ease, box-shadow .2s ease;
  }
  .rf-select:focus{
    outline:none;
    box-shadow:0 0 0 .25rem var(--ring);
    border-color:var(--brand);
  }

  /* Actions */
  .rf-actions{
    margin-left:auto;
    display:flex;
    gap:10px;
    align-items:center;
  }

  .rf-btn{
    border-radius:999px;
    padding:10px 16px;
    font-weight:700;
    display:inline-flex;
    gap:8px;
    align-items:center;
    white-space:nowrap;
    cursor:pointer;
    transition:all .2s ease;
    border:1px solid transparent;
  }

  /* Bouton Orange gradient */
  .rf-btn-apply{
    background:linear-gradient(90deg,var(--brand),var(--brand-2));
    color:#fff;
    box-shadow:0 6px 22px rgba(255,111,60,.25);
  }
  .rf-btn-apply:hover{
    filter:brightness(1.09);
    box-shadow:0 8px 30px rgba(255,111,60,.35);
  }

  /* Reset */
  .rf-btn-reset{
    background:#fff;
    color:var(--ink);
    border-color:var(--line);
  }
  .rf-btn-reset:hover{
    background:#fff5f0;
    border-color:var(--brand);
  }

  /* Advanced */
  .rf-btn-adv{
    background:#fff;
    border-color:var(--line);
    color:#444;
  }
  .rf-btn-adv:hover{
    border-color:var(--brand);
    color:var(--brand);
    box-shadow:0 4px 14px rgba(255,111,60,.20);
  }
  .rf-btn-adv[aria-expanded="true"]{
    border-color:var(--brand);
    background:#fff7f3;
    color:var(--brand);
  }

  /* Options avancées */
  .rf-advanced{
    border-top:1px dashed var(--line);
    padding:10px 14px 14px;
    transition:max-height .28s ease, padding .2s ease;
  }
  .rf-advanced.collapsed{
    max-height:0;
    padding-top:0 !important;
    padding-bottom:0 !important;
    overflow:hidden;
  }

  .rf-subtitle{
    font-weight:700;
    color:var(--ink);
    margin-bottom:6px;
  }

  @media (max-width: 768px){
    .rf-field{ min-width:100%; }
    .rf-actions{ width:100%; justify-content:flex-start; }
  }
</style>


<!-- ===== JS: placer au-dessus des onglets + toggle + URL + event ===== -->


