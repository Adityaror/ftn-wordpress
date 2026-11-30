/**
 * FIX THE NOISE (FTN) WordPress Theme Interactive Logic
 * Supports live Customizer on-page editing + dynamic state updates.
 */
(function () {
  'use strict';

  var data = window.FTN_DATA || {};
  var discoverTabs = data.discoverTabs || [];
  var collectionProducts = data.collectionProducts || [];
  var craftSteps = data.craftTimelineSteps || [];
  var endorsements = data.industryEndorsements || [];
  var uiStrings = data.uiStrings || {};

  function getAllProducts() {
    var list = [];
    discoverTabs.forEach(function (tab) {
      if (Array.isArray(tab.products)) {
        tab.products.forEach(function (p) {
          list.push(p);
        });
      }
    });
    if (Array.isArray(collectionProducts)) {
      collectionProducts.forEach(function (cp) {
        list.push(cp);
      });
    }
    return list;
  }

  function findProductById(id) {
    var products = getAllProducts();
    for (var i = 0; i < products.length; i++) {
      if (products[i].id === id) return products[i];
    }
    return null;
  }

  /* ========================================================================
   * 1. HEADER: STICKY SOLID STATE, MULTI-LEVEL FLYOUTS & MOBILE DRAWER
   * ======================================================================== */
  var headerEl = document.getElementById('ftn-header');
  var isScrolled = false;
  var isHeaderHovered = false;
  var hasActiveDropdown = false;
  var mobileMenuOpen = false;

  function updateHeaderAppearance() {
    if (!headerEl) return;
    var forceSolid = headerEl.getAttribute('data-force-solid') === 'true';
    var isSolid =
      forceSolid || isScrolled || isHeaderHovered || hasActiveDropdown || mobileMenuOpen;
    if (isSolid) {
      headerEl.className =
        'fixed top-0 left-0 right-0 z-50 h-[78px] xl:h-[92.5px] transition-colors duration-200 bg-[#121212] text-white shadow-[0_6px_24px_rgba(0,0,0,0.35)] border-b border-[#262626]';
    } else {
      headerEl.className =
        'fixed top-0 left-0 right-0 z-50 h-[78px] xl:h-[92.5px] transition-colors duration-200 bg-gradient-to-b from-black/80 via-black/40 to-transparent text-white';
    }
  }

  function onWindowScroll() {
    isScrolled = window.scrollY > 24;
    updateHeaderAppearance();
  }
  window.addEventListener('scroll', onWindowScroll, { passive: true });
  onWindowScroll();

  var navItems = document.querySelectorAll('.ftn-nav-item');

  function closeAllDesktopDropdowns() {
    hasActiveDropdown = false;
    navItems.forEach(function (item) {
      var trigger = item.querySelector('.ftn-nav-trigger');
      var panel = item.querySelector('.ftn-dropdown-panel');
      if (trigger) trigger.classList.remove('is-active');
      if (panel) panel.classList.add('hidden');
      var nestedPanels = item.querySelectorAll('.ftn-nested-panel');
      nestedPanels.forEach(function (np) {
        np.classList.add('hidden');
      });
    });
    updateHeaderAppearance();
  }

  if (headerEl) {
    headerEl.addEventListener('mouseenter', function () {
      isHeaderHovered = true;
      updateHeaderAppearance();
    });
    headerEl.addEventListener('mouseleave', function () {
      isHeaderHovered = false;
      closeAllDesktopDropdowns();
    });
  }

  navItems.forEach(function (item) {
    var hasDropdown = item.getAttribute('data-has-dropdown') === 'true';
    var trigger = item.querySelector('.ftn-nav-trigger');
    var panel = item.querySelector('.ftn-dropdown-panel');

    item.addEventListener('mouseenter', function () {
      closeAllDesktopDropdowns();
      if (hasDropdown && panel) {
        hasActiveDropdown = true;
        panel.classList.remove('hidden');
        if (trigger) trigger.classList.add('is-active');
        updateHeaderAppearance();
      }
    });

    var subItems = item.querySelectorAll('.ftn-sub-item');
    subItems.forEach(function (subItem) {
      var hasNested = subItem.getAttribute('data-has-nested') === 'true';
      var subTrigger = subItem.querySelector('.ftn-sub-trigger');
      var nestedPanel = subItem.querySelector('.ftn-nested-panel');

      subItem.addEventListener('mouseenter', function () {
        subItems.forEach(function (other) {
          var np = other.querySelector('.ftn-nested-panel');
          var st = other.querySelector('.ftn-sub-trigger');
          if (np) np.classList.add('hidden');
          if (st) {
            st.classList.remove('text-[#121212]', 'bg-[#F5EFEA]');
            st.classList.add('text-[#282828]/85');
          }
        });
        if (hasNested && nestedPanel) {
          nestedPanel.classList.remove('hidden');
          if (subTrigger) {
            subTrigger.classList.add('text-[#121212]', 'bg-[#F5EFEA]');
          }
        }
      });
    });
  });

  // Mobile Menu Drawer & Nested Accordions
  var mobileMenuDrawer = document.getElementById('ftn-mobile-menu-drawer');
  var mobileMenuOpenBtn = document.getElementById('ftn-mobile-menu-open');
  var mobileMenuCloseBtn = document.getElementById('ftn-mobile-menu-close');
  var mobileMenuBackdrop = document.getElementById('ftn-mobile-menu-backdrop');

  function setMobileMenu(open) {
    mobileMenuOpen = open;
    if (mobileMenuDrawer) {
      mobileMenuDrawer.classList.toggle('hidden', !open);
    }
    updateHeaderAppearance();
  }

  if (mobileMenuOpenBtn) {
    mobileMenuOpenBtn.addEventListener('click', function () {
      setMobileMenu(true);
    });
  }
  if (mobileMenuCloseBtn) {
    mobileMenuCloseBtn.addEventListener('click', function () {
      setMobileMenu(false);
    });
  }
  if (mobileMenuBackdrop) {
    mobileMenuBackdrop.addEventListener('click', function () {
      setMobileMenu(false);
    });
  }

  document.querySelectorAll('.ftn-mobile-accordion-item').forEach(function (accItem) {
    var triggers = accItem.querySelectorAll('.ftn-mobile-acc-trigger');
    var panel = accItem.querySelector('.ftn-mobile-acc-panel');
    var icon = accItem.querySelector('.ftn-mobile-acc-icon');

    triggers.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var hasChildren = btn.getAttribute('data-has-children') === 'true';
        if (!hasChildren || !panel) {
          setMobileMenu(false);
          return;
        }
        var isHidden = panel.classList.contains('hidden');
        document.querySelectorAll('.ftn-mobile-acc-panel').forEach(function (p) {
          p.classList.add('hidden');
        });
        document.querySelectorAll('.ftn-mobile-acc-icon').forEach(function (ic) {
          ic.textContent = '+';
        });
        if (isHidden) {
          panel.classList.remove('hidden');
          if (icon) icon.textContent = '−';
        }
      });
    });
  });

  document.querySelectorAll('.ftn-mobile-sub-accordion-item').forEach(function (subAccItem) {
    var triggers = subAccItem.querySelectorAll('.ftn-mobile-sub-trigger');
    var panel = subAccItem.querySelector('.ftn-mobile-sub-panel');
    var icon = subAccItem.querySelector('.ftn-mobile-sub-icon');

    triggers.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var hasSub = btn.getAttribute('data-has-sub-children') === 'true';
        if (!hasSub || !panel) {
          setMobileMenu(false);
          return;
        }
        var isHidden = panel.classList.contains('hidden');
        if (isHidden) {
          panel.classList.remove('hidden');
          if (icon) icon.textContent = '−';
        } else {
          panel.classList.add('hidden');
          if (icon) icon.textContent = '+';
        }
      });
    });
  });

  document.querySelectorAll('.ftn-mobile-leaf-close').forEach(function (btn) {
    btn.addEventListener('click', function () {
      setMobileMenu(false);
    });
  });

  /* ========================================================================
   * 2. HERO SLIDESHOW (6s Auto-Rotate + Pause on Hover + Progress Bars)
   * ======================================================================== */
  var heroSection = document.getElementById('ftn-hero-slideshow');
  var heroSlides = document.querySelectorAll('.ftn-hero-slide');
  var heroBgImgs = document.querySelectorAll('.ftn-hero-bg-img');
  var heroIndicators = document.querySelectorAll('.ftn-hero-indicator');
  var currentHeroSlide = 0;
  var heroPaused = false;

  function showHeroSlide(index) {
    if (!heroSlides.length) return;
    currentHeroSlide = (index + heroSlides.length) % heroSlides.length;

    heroSlides.forEach(function (slide, idx) {
      var active = idx === currentHeroSlide;
      if (active) {
        slide.classList.remove('opacity-0', 'absolute', 'inset-0', 'pointer-events-none', 'z-0');
        slide.classList.add('opacity-100', 'relative', 'z-10');
      } else {
        slide.classList.remove('opacity-100', 'relative', 'z-10');
        slide.classList.add('opacity-0', 'absolute', 'inset-0', 'pointer-events-none', 'z-0');
      }
    });

    heroBgImgs.forEach(function (img, idx) {
      var active = idx === currentHeroSlide;
      img.classList.toggle('opacity-100', active);
      img.classList.toggle('opacity-0', !active);
    });

    heroIndicators.forEach(function (ind, idx) {
      var bar = ind.querySelector('.ftn-hero-indicator-bar');
      if (!bar) return;
      if (idx === currentHeroSlide) {
        bar.classList.remove('w-0', 'group-hover:w-1/2');
        bar.classList.add('w-full');
      } else {
        bar.classList.remove('w-full');
        bar.classList.add('w-0', 'group-hover:w-1/2');
      }
    });
  }

  heroIndicators.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var target = parseInt(btn.getAttribute('data-slide-to'), 10);
      if (!isNaN(target)) showHeroSlide(target);
    });
  });

  if (heroSection) {
    heroSection.addEventListener('mouseenter', function () {
      heroPaused = true;
    });
    heroSection.addEventListener('mouseleave', function () {
      heroPaused = false;
    });
    setInterval(function () {
      if (!heroPaused && heroSlides.length > 1) {
        showHeroSlide(currentHeroSlide + 1);
      }
    }, 6000);
  }

  /* ========================================================================
   * 3. HOMEPAGE DISCOVER TABS & SEPARATE PRODUCTS COLLECTION PAGE FACETS
   * ======================================================================== */
  // Bento cards navigation to separate Products Collection Page
  document.querySelectorAll('.ftn-bento-card[data-navigate-url]').forEach(function (card) {
    card.addEventListener('click', function (e) {
      if (
        e.target.closest('.ftn-editable') ||
        e.target.closest('[data-ftn-setting]')
      ) {
        return;
      }
      var isCustomizer =
        typeof window.parent !== 'undefined' &&
        typeof window.parent.wp !== 'undefined' &&
        typeof window.parent.wp.customize !== 'undefined';
      if (isCustomizer) return;
      var url = card.getAttribute('data-navigate-url');
      if (url) window.location.href = url;
    });
  });

  var discoverTabBtns = document.querySelectorAll('.ftn-discover-tab-btn');
  var discoverPanels = document.querySelectorAll('.ftn-discover-panel');
  var collectionGrid = document.getElementById('ftn-collection-grid');
  var collectionCards = Array.prototype.slice.call(
    document.querySelectorAll('.ftn-collection-card')
  );
  var productCountEl = document.getElementById('ftn-collection-product-count');
  var priceRangeSlider = document.getElementById('ftn-price-range-slider');
  var priceRangeDisplay = document.getElementById('ftn-price-range-display');
  var priceApplyBtn = document.getElementById('ftn-price-apply-btn');
  var priceApplyLabel = document.getElementById('ftn-price-apply-label');
  var priceResetBtn = document.getElementById('ftn-price-reset-btn');
  var sortPopoverTrigger = document.getElementById('ftn-sort-popover-trigger');
  var sortPopoverMenu = document.getElementById('ftn-sort-popover-menu');
  var sortPopoverClose = document.getElementById('ftn-sort-popover-close');
  var sortSelectedLabel = document.getElementById('ftn-sort-selected-label');
  var sortChevron = document.getElementById('ftn-sort-chevron');
  var sortOptionBtns = document.querySelectorAll('.ftn-sort-option');

  var currentDiscoverTab = 'all';
  var pendingMaxPrice = 18900;
  var currentMaxPrice = 18900;
  var currentSortBy = 'best-selling';

  // Store original DOM order index on each card
  collectionCards.forEach(function (card, idx) {
    card.dataset.origIndex = String(idx);
  });

  function updateCollectionGrid() {
    if (!collectionGrid) return;

    var visibleCards = [];
    collectionCards.forEach(function (card) {
      var tab = card.getAttribute('data-product-tab');
      var price = parseInt(card.getAttribute('data-product-price') || '0', 10);
      var matchTab = currentDiscoverTab === 'all' || tab === currentDiscoverTab;
      var matchPrice = price <= currentMaxPrice;
      if (matchTab && matchPrice) {
        card.classList.remove('hidden');
        card.classList.add('flex');
        visibleCards.push(card);
      } else {
        card.classList.remove('flex');
        card.classList.add('hidden');
      }
    });

    // Sort visible cards
    var sorted = visibleCards.slice().sort(function (a, b) {
      var pa = parseInt(a.getAttribute('data-product-price') || '0', 10);
      var pb = parseInt(b.getAttribute('data-product-price') || '0', 10);
      if (currentSortBy === 'price-ascending') return pa - pb;
      if (currentSortBy === 'price-descending') return pb - pa;
      return (
        parseInt(a.dataset.origIndex || '0', 10) -
        parseInt(b.dataset.origIndex || '0', 10)
      );
    });

    sorted.forEach(function (card) {
      collectionGrid.appendChild(card);
    });

    var productCountNumEl = document.getElementById('ftn-collection-product-count-num');
    if (productCountNumEl) {
      productCountNumEl.textContent = String(visibleCards.length);
    } else if (productCountEl) {
      var c = visibleCards.length;
      productCountEl.textContent = c + ' ' + (c === 1 ? 'product' : 'products');
    }
  }

  function activateDiscoverTab(tabId) {
    currentDiscoverTab = tabId || 'all';
    discoverTabBtns.forEach(function (b) {
      var active = b.getAttribute('data-discover-tab') === currentDiscoverTab;
      var bar = b.querySelector('.ftn-discover-tab-bar');
      b.setAttribute('aria-selected', active ? 'true' : 'false');
      if (active) {
        b.classList.remove('text-[#282828]/60', 'hover:text-[#282828]');
        b.classList.add('text-[#282828]', 'font-bold');
        if (bar) {
          bar.classList.remove('scale-x-0');
          bar.classList.add('scale-x-100');
        }
      } else {
        b.classList.remove('text-[#282828]', 'font-bold');
        b.classList.add('text-[#282828]/60', 'hover:text-[#282828]');
        if (bar) {
          bar.classList.remove('scale-x-100');
          bar.classList.add('scale-x-0');
        }
      }
    });

    if (discoverPanels.length > 0) {
      discoverPanels.forEach(function (panel) {
        var isMatch = panel.getAttribute('data-discover-panel') === currentDiscoverTab;
        panel.classList.toggle('hidden', !isMatch);
      });
    }

    updateCollectionGrid();
  }

  discoverTabBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      activateDiscoverTab(btn.getAttribute('data-discover-tab'));
    });
  });

  function updateApplyButtonState() {
    if (!priceApplyBtn) return;
    var hasUnapplied = pendingMaxPrice !== currentMaxPrice;
    if (hasUnapplied) {
      priceApplyBtn.classList.remove('bg-[#282828]', 'border-[#282828]');
      priceApplyBtn.classList.add('bg-[#D3322A]', 'border-[#D3322A]');
    } else {
      priceApplyBtn.classList.remove('bg-[#D3322A]', 'border-[#D3322A]');
      priceApplyBtn.classList.add('bg-[#282828]', 'border-[#282828]');
    }
    if (priceResetBtn) {
      priceResetBtn.classList.toggle('hidden', currentMaxPrice >= 18900);
    }
  }

  if (priceRangeSlider) {
    priceRangeSlider.addEventListener('input', function (e) {
      pendingMaxPrice = parseInt(e.target.value, 10) || 18900;
      if (priceRangeDisplay) {
        priceRangeDisplay.textContent =
          'MRP ₹1,850 – ₹' + pendingMaxPrice.toLocaleString('en-IN');
      }
      updateApplyButtonState();
    });
  }

  if (priceApplyBtn) {
    priceApplyBtn.addEventListener('click', function (e) {
      if (
        e.target.closest('.ftn-editable') &&
        typeof window.parent !== 'undefined' &&
        typeof window.parent.wp !== 'undefined' &&
        typeof window.parent.wp.customize !== 'undefined'
      ) {
        return;
      }
      currentMaxPrice = pendingMaxPrice;
      updateCollectionGrid();
      updateApplyButtonState();

      if (priceApplyLabel) {
        var origText = priceApplyLabel.getAttribute('data-orig-text') || priceApplyLabel.textContent || 'APPLY';
        priceApplyLabel.setAttribute('data-orig-text', origText);
        priceApplyLabel.textContent = 'APPLIED ✓';
        setTimeout(function () {
          priceApplyLabel.textContent = origText;
        }, 1100);
      }
    });
  }

  if (priceResetBtn) {
    priceResetBtn.addEventListener('click', function () {
      pendingMaxPrice = 18900;
      currentMaxPrice = 18900;
      if (priceRangeSlider) priceRangeSlider.value = '18900';
      if (priceRangeDisplay) {
        priceRangeDisplay.textContent = 'MRP ₹1,850 – ₹18,900';
      }
      updateCollectionGrid();
      updateApplyButtonState();
    });
  }

  function setSortPopoverOpen(open) {
    if (!sortPopoverMenu) return;
    sortPopoverMenu.classList.toggle('hidden', !open);
    if (sortPopoverTrigger) {
      sortPopoverTrigger.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
    if (sortChevron) {
      sortChevron.classList.toggle('rotate-180', open);
    }
  }

  if (sortPopoverTrigger && sortPopoverMenu) {
    sortPopoverTrigger.addEventListener('click', function (e) {
      e.stopPropagation();
      var isHidden = sortPopoverMenu.classList.contains('hidden');
      setSortPopoverOpen(isHidden);
    });
  }
  if (sortPopoverClose) {
    sortPopoverClose.addEventListener('click', function () {
      setSortPopoverOpen(false);
    });
  }
  document.addEventListener('click', function (e) {
    if (
      sortPopoverMenu &&
      !sortPopoverMenu.classList.contains('hidden') &&
      !sortPopoverMenu.contains(e.target) &&
      e.target !== sortPopoverTrigger
    ) {
      setSortPopoverOpen(false);
    }
  });

  sortOptionBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      currentSortBy = btn.getAttribute('data-sort-value') || 'best-selling';
      var label = btn.getAttribute('data-sort-label') || 'Best selling';
      if (sortSelectedLabel) sortSelectedLabel.textContent = label;

      sortOptionBtns.forEach(function (other) {
        var sel = other === btn;
        var chk = other.querySelector('.ftn-sort-check');
        if (sel) {
          other.classList.add('bg-[#F5EFEA]', 'text-[#121212]', 'font-semibold');
          other.classList.remove('text-[#282828]/85');
          if (chk) chk.classList.remove('hidden');
        } else {
          other.classList.remove('bg-[#F5EFEA]', 'text-[#121212]', 'font-semibold');
          other.classList.add('text-[#282828]/85');
          if (chk) chk.classList.add('hidden');
        }
      });

      setSortPopoverOpen(false);
      updateCollectionGrid();
    });
  });

  /* ========================================================================
   * 4. OUR MANUFACTURING CRAFT (4-Step Interactive Timeline)
   * ======================================================================== */
  var currentCraftIdx = 0;
  var craftImageBox = document.getElementById('ftn-craft-image-box');
  var craftImage = document.getElementById('ftn-craft-image');
  var craftBadge = document.getElementById('ftn-craft-badge');
  var craftHeading = document.getElementById('ftn-craft-heading');
  var craftDesc = document.getElementById('ftn-craft-description');
  var craftStepBtns = document.querySelectorAll('.ftn-craft-step-btn');

  function setCraftStep(idx) {
    if (!craftSteps.length) return;
    currentCraftIdx = (idx + craftSteps.length) % craftSteps.length;
    var step = craftSteps[currentCraftIdx];
    var stepNum = currentCraftIdx + 1;

    if (craftImageBox) {
      craftImageBox.setAttribute('data-ftn-img-key', 'craft_s' + stepNum + '_image');
    }
    if (craftImage) {
      craftImage.src = step.imageUrl;
      craftImage.alt = step.heading;
      craftImage.setAttribute('data-ftn-src', 'craft_s' + stepNum + '_image');
    }
    if (craftBadge) {
      craftBadge.textContent = step.tabLabel;
      craftBadge.setAttribute('data-ftn-setting', 'craft_s' + stepNum + '_tab_label');
    }
    if (craftHeading) {
      craftHeading.textContent = step.heading;
      craftHeading.setAttribute('data-ftn-setting', 'craft_s' + stepNum + '_heading');
    }
    if (craftDesc) {
      craftDesc.textContent = step.description;
      craftDesc.setAttribute('data-ftn-setting', 'craft_s' + stepNum + '_description');
    }

    craftStepBtns.forEach(function (btn, i) {
      var active = i === currentCraftIdx;
      var bar = btn.querySelector('.ftn-craft-step-bar');
      var label = btn.querySelector('.ftn-craft-step-label');
      if (bar) {
        bar.classList.toggle('w-full', active);
        bar.classList.toggle('w-0', !active);
        bar.classList.toggle('group-hover:w-1/2', !active);
      }
      if (label) {
        if (active) {
          label.classList.remove('text-white/50', 'group-hover:text-white/80');
          label.classList.add('text-white', 'font-semibold');
        } else {
          label.classList.remove('text-white', 'font-semibold');
          label.classList.add('text-white/50', 'group-hover:text-white/80');
        }
      }
    });
  }

  var craftPrev = document.getElementById('ftn-craft-prev');
  var craftNext = document.getElementById('ftn-craft-next');
  if (craftPrev) {
    craftPrev.addEventListener('click', function () {
      setCraftStep(currentCraftIdx - 1);
    });
  }
  if (craftNext) {
    craftNext.addEventListener('click', function () {
      setCraftStep(currentCraftIdx + 1);
    });
  }
  craftStepBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var idx = parseInt(btn.getAttribute('data-craft-step'), 10);
      if (!isNaN(idx)) setCraftStep(idx);
    });
  });

  /* ========================================================================
   * 5. ACOUSTIC BENCHMARKS & APPLICATION STANDARDS
   * ======================================================================== */
  var currentQuoteIdx = 0;
  var quoteCards = document.querySelectorAll('.ftn-quote-card');
  var quoteTextEl = document.getElementById('ftn-quote-text');
  var quoteAttrEl = document.getElementById('ftn-quote-attribution');

  function setBenchmarkQuote(idx) {
    if (!endorsements.length) return;
    currentQuoteIdx = (idx + endorsements.length) % endorsements.length;
    var item = endorsements[currentQuoteIdx];
    var benchNum = currentQuoteIdx + 1;

    if (quoteTextEl) {
      quoteTextEl.textContent = item.quote;
      quoteTextEl.setAttribute('data-ftn-setting', 'bench_' + benchNum + '_quote');
    }
    if (quoteAttrEl) {
      quoteAttrEl.textContent = item.attribution;
      quoteAttrEl.setAttribute('data-ftn-setting', 'bench_' + benchNum + '_attribution');
    }

    quoteCards.forEach(function (card, i) {
      var active = i === currentQuoteIdx;
      var badge = card.querySelector('.ftn-quote-card-badge');
      var caption = card.querySelector('.ftn-quote-card-caption');

      if (active) {
        card.className =
          'ftn-quote-card p-5 sm:p-6 text-left border transition-all duration-300 cursor-pointer bg-[#121212] text-white border-[#121212] shadow-lg';
        if (badge) {
          badge.classList.remove('text-[#282828]');
          badge.classList.add('text-[#D3322A]');
        }
        if (caption) {
          caption.classList.remove('text-[#282828]/70');
          caption.classList.add('text-white/90');
        }
      } else {
        card.className =
          'ftn-quote-card p-5 sm:p-6 text-left border transition-all duration-300 cursor-pointer bg-[#FAF4F0] text-[#282828] border-[#DED9D5] hover:border-[#282828]';
        if (badge) {
          badge.classList.remove('text-[#D3322A]');
          badge.classList.add('text-[#282828]');
        }
        if (caption) {
          caption.classList.remove('text-white/90');
          caption.classList.add('text-[#282828]/70');
        }
      }
    });
  }

  quoteCards.forEach(function (card) {
    card.addEventListener('click', function () {
      var idx = parseInt(card.getAttribute('data-quote-index'), 10);
      if (!isNaN(idx)) setBenchmarkQuote(idx);
    });
  });

  var quotePrev = document.getElementById('ftn-quote-prev');
  var quoteNext = document.getElementById('ftn-quote-next');
  if (quotePrev) {
    quotePrev.addEventListener('click', function () {
      setBenchmarkQuote(currentQuoteIdx - 1);
    });
  }
  if (quoteNext) {
    quoteNext.addEventListener('click', function () {
      setBenchmarkQuote(currentQuoteIdx + 1);
    });
  }

  /* ========================================================================
   * 6. KARKHANA FACILITY SLIDESHOW (5s Auto-Crossfade)
   * ======================================================================== */
  var karkhanaSection = document.getElementById('karkhana');
  var facilitySlides = document.querySelectorAll('.ftn-facility-slide');
  var currentFacilityIdx = 0;

  if (facilitySlides.length > 1) {
    setInterval(function () {
      currentFacilityIdx = (currentFacilityIdx + 1) % facilitySlides.length;
      if (karkhanaSection) {
        karkhanaSection.setAttribute(
          'data-ftn-img-key',
          'karkhana_slide_' + (currentFacilityIdx + 1) + '_image'
        );
      }
      facilitySlides.forEach(function (img, idx) {
        var active = idx === currentFacilityIdx;
        img.classList.toggle('opacity-100', active);
        img.classList.toggle('z-10', active);
        img.classList.toggle('opacity-0', !active);
        img.classList.toggle('z-0', !active);
      });
    }, 5000);
  }

  /* ========================================================================
   * 7. DRAWERS, MODALS & B2B RFQ CART STATE
   * ======================================================================== */
  var validatedSpec = '';
  var pendingProductForSpec = null;

  var initialProducts = getAllProducts();
  var initialProduct = findProductById('ftn-xlr-02') || initialProducts[0];
  var cartItems = initialProduct ? [{ product: initialProduct, quantity: 1 }] : [];

  var searchDrawer = document.getElementById('ftn-search-drawer');
  var searchInput = document.getElementById('ftn-search-input');
  var searchHeading = document.getElementById('ftn-search-heading');
  var searchResults = document.getElementById('ftn-search-results');

  var specModal = document.getElementById('ftn-spec-modal');
  var specModalTitle = document.getElementById('ftn-spec-modal-product-title');
  var specModalForm = document.getElementById('ftn-spec-modal-form');
  var specLengthSelect = document.getElementById('ftn-spec-length-select');

  var cartDrawer = document.getElementById('ftn-cart-drawer');
  var headerCartCount = document.getElementById('ftn-header-cart-count');
  var cartCountSuffix = document.getElementById('ftn-cart-header-count-suffix');
  var cartFooterCount = document.getElementById('ftn-cart-footer-count');
  var cartEmptyEl = document.getElementById('ftn-cart-empty');
  var cartFilledEl = document.getElementById('ftn-cart-filled');
  var cartItemsListEl = document.getElementById('ftn-cart-items-list');
  var cartRecsEl = document.getElementById('ftn-cart-recommendations');

  var accountModal = document.getElementById('ftn-account-modal');

  function openSearchDrawer() {
    if (!searchDrawer) return;
    searchDrawer.classList.remove('hidden');
    renderSearchResults(searchInput ? searchInput.value : '');
    if (searchInput) {
      setTimeout(function () {
        searchInput.focus();
      }, 50);
    }
  }

  function closeSearchDrawer() {
    if (searchDrawer) searchDrawer.classList.add('hidden');
  }

  function openCartDrawer() {
    if (!cartDrawer) return;
    renderCart();
    cartDrawer.classList.remove('hidden');
  }

  function closeCartDrawer() {
    if (cartDrawer) cartDrawer.classList.add('hidden');
  }

  function openAccountModal() {
    if (accountModal) accountModal.classList.remove('hidden');
  }

  function closeAccountModal() {
    if (accountModal) accountModal.classList.add('hidden');
  }

  function openSpecModal(product) {
    pendingProductForSpec = product;
    if (specModalTitle) specModalTitle.textContent = product.title;
    if (specModal) specModal.classList.remove('hidden');
  }

  function closeSpecModal() {
    pendingProductForSpec = null;
    if (specModal) specModal.classList.add('hidden');
  }

  function addProductToCart(product) {
    if (!product) return;
    var found = false;
    cartItems.forEach(function (item) {
      if (item.product.id === product.id) {
        item.quantity += 1;
        found = true;
      }
    });
    if (!found) {
      cartItems.push({ product: product, quantity: 1 });
    }
    renderCart();
  }

  function handleSelectProductForCart(product) {
    if (!product) return;
    if (!validatedSpec) {
      openSpecModal(product);
    } else {
      addProductToCart(product);
      openCartDrawer();
    }
  }

  function updateQuantity(productId, delta) {
    cartItems = cartItems
      .map(function (item) {
        if (item.product.id === productId) {
          return { product: item.product, quantity: item.quantity + delta };
        }
        return item;
      })
      .filter(function (item) {
        return item.quantity > 0;
      });
    renderCart();
  }

  function removeItem(productId) {
    cartItems = cartItems.filter(function (item) {
      return item.product.id !== productId;
    });
    renderCart();
  }

  function renderCart() {
    var totalCount = cartItems.reduce(function (sum, item) {
      return sum + item.quantity;
    }, 0);

    if (headerCartCount) headerCartCount.textContent = String(totalCount);
    if (cartCountSuffix) {
      cartCountSuffix.textContent =
        '(' + totalCount + ' ' + (totalCount === 1 ? 'assembly' : 'assemblies') + ')';
    }
    if (cartFooterCount) {
      cartFooterCount.textContent = totalCount + ' Line Items Selected';
    }

    if (cartItems.length === 0) {
      if (cartEmptyEl) cartEmptyEl.classList.remove('hidden');
      if (cartFilledEl) cartFilledEl.classList.add('hidden');
    } else {
      if (cartEmptyEl) cartEmptyEl.classList.add('hidden');
      if (cartFilledEl) cartFilledEl.classList.remove('hidden');
    }

    if (cartItemsListEl) {
      cartItemsListEl.innerHTML = '';
      cartItems.forEach(function (entry) {
        var product = findProductById(entry.product.id) || entry.product;
        var pkey = product.key || '';
        var quantity = entry.quantity;
        var row = document.createElement('div');
        row.className = 'py-4 first:pt-0 flex gap-4';
        row.innerHTML =
          '<img src="' +
          product.primaryImage +
          '" alt="' +
          product.title.replace(/"/g, '&quot;') +
          '" data-ftn-src="prod_' +
          pkey +
          '_primary_image" class="w-20 h-20 object-cover bg-[#F5F2EE] border border-[#DED9D5] shrink-0" />' +
          '<div class="flex-1 min-w-0">' +
          '<h5 data-ftn-setting="prod_' +
          pkey +
          '_title" class="font-heroineMed text-[15px] text-[#282828] leading-[1.35]">' +
          product.title +
          '</h5>' +
          '<p data-ftn-setting="prod_' +
          pkey +
          '_net_weight" class="font-infini text-[12px] text-[#282828]/75 mt-0.5">' +
          product.netWeight +
          '</p>' +
          '<p class="font-infini text-[12px] text-[#D3322A] font-semibold">Spec: ' +
          (validatedSpec || product.priceFormatted) +
          '</p>' +
          '<div class="mt-3 flex items-center gap-4">' +
          '<div class="inline-flex items-center border border-[#DED9D5] bg-white">' +
          '<button type="button" data-qty-minus="' +
          product.id +
          '" class="w-7 h-7 flex items-center justify-center text-[#282828] hover:bg-[#F5F5F5]">−</button>' +
          '<span class="px-3 font-infini text-[13px]">' +
          quantity +
          '</span>' +
          '<button type="button" data-qty-plus="' +
          product.id +
          '" class="w-7 h-7 flex items-center justify-center text-[#282828] hover:bg-[#F5F5F5]">+</button>' +
          '</div>' +
          '<button type="button" data-remove-item="' +
          product.id +
          '" class="font-infini text-[12px] text-[#282828]/70 underline hover:text-[#282828]">Remove</button>' +
          '</div>' +
          '</div>';
        cartItemsListEl.appendChild(row);
      });

      cartItemsListEl.querySelectorAll('[data-qty-minus]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          updateQuantity(btn.getAttribute('data-qty-minus'), -1);
        });
      });
      cartItemsListEl.querySelectorAll('[data-qty-plus]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          updateQuantity(btn.getAttribute('data-qty-plus'), 1);
        });
      });
      cartItemsListEl.querySelectorAll('[data-remove-item]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          removeItem(btn.getAttribute('data-remove-item'));
        });
      });
    }

    if (cartRecsEl) {
      cartRecsEl.innerHTML = '';
      var recs = getAllProducts()
        .filter(function (p) {
          return !cartItems.some(function (item) {
            return item.product.id === p.id;
          });
        })
        .slice(0, 4);

      recs.forEach(function (rec) {
        var card = document.createElement('div');
        card.className = 'flex flex-col text-left';
        card.innerHTML =
          '<div class="relative aspect-square w-full bg-[#F5F2EE] border border-[#DED9D5]/60 mb-2 overflow-hidden">' +
          '<img src="' +
          rec.primaryImage +
          '" alt="' +
          rec.title.replace(/"/g, '&quot;') +
          '" class="w-full h-full object-cover" />' +
          '</div>' +
          '<h6 class="font-heroineMed text-[13px] leading-[1.35] text-[#282828] mb-0.5">' +
          rec.title +
          '</h6>' +
          '<p class="font-infini text-[11px] text-[#282828]/75 mb-1.5">' +
          rec.netWeight +
          '</p>' +
          '<button type="button" data-rec-add="' +
          rec.id +
          '" class="self-start font-infini text-[12px] text-[#D3322A] font-semibold underline underline-offset-4 hover:text-[#121212]">+ Add to enquiry</button>';
        cartRecsEl.appendChild(card);
      });

      cartRecsEl.querySelectorAll('[data-rec-add]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var p = findProductById(btn.getAttribute('data-rec-add'));
          if (p) handleSelectProductForCart(p);
        });
      });
    }
  }

  function renderSearchResults(query) {
    if (!searchResults) return;
    var q = (query || '').trim().toLowerCase();
    if (searchHeading) {
      searchHeading.textContent = q
        ? uiStrings.search_heading_matching || 'MATCHING CABLE ASSEMBLIES'
        : uiStrings.search_heading_default || 'FLAGSHIP CABLE SERIES';
      searchHeading.setAttribute(
        'data-ftn-setting',
        q ? 'search_heading_matching' : 'search_heading_default'
      );
    }

    var all = getAllProducts();
    var filtered = q
      ? all.filter(function (p) {
        return (
          p.title.toLowerCase().indexOf(q) !== -1 ||
          (p.netWeight && p.netWeight.toLowerCase().indexOf(q) !== -1)
        );
      })
      : all.slice(0, 4);

    searchResults.innerHTML = '';
    if (filtered.length === 0) {
      searchResults.innerHTML =
        '<p class="font-infini text-[14px] text-[#282828]/70 py-8">No cable assemblies matched &ldquo;' +
        query +
        '&rdquo;.</p>';
      return;
    }

    filtered.forEach(function (product) {
      var item = document.createElement('div');
      item.className = 'flex items-center gap-4 group cursor-pointer';
      item.innerHTML =
        '<img src="' +
        product.primaryImage +
        '" alt="' +
        product.title.replace(/"/g, '&quot;') +
        '" class="w-16 h-16 object-cover bg-[#F5F2EE] border border-[#DED9D5] shrink-0" />' +
        '<div class="flex-1 min-w-0">' +
        '<h5 class="font-heroineMed text-[14px] text-[#282828] group-hover:text-[#D3322A] truncate">' +
        product.title +
        '</h5>' +
        '<p class="font-infini text-[12px] text-[#282828]/70">' +
        product.netWeight +
        '</p>' +
        '<p class="font-infiniBold text-[12px] text-[#282828]">' +
        product.priceFormatted +
        '</p>' +
        '</div>';
      item.addEventListener('click', function () {
        closeSearchDrawer();
        handleSelectProductForCart(product);
      });
      searchResults.appendChild(item);
    });
  }

  if (searchInput) {
    searchInput.addEventListener('input', function (e) {
      renderSearchResults(e.target.value);
    });
  }

  if (specModalForm) {
    specModalForm.addEventListener('submit', function (e) {
      e.preventDefault();
      if (specLengthSelect) {
        validatedSpec = specLengthSelect.value;
      }
      var product = pendingProductForSpec;
      closeSpecModal();
      if (product) {
        addProductToCart(product);
        openCartDrawer();
      }
    });
  }

  document.querySelectorAll('[data-action="open-search"]').forEach(function (el) {
    el.addEventListener('click', openSearchDrawer);
  });
  document.querySelectorAll('[data-action="close-search"]').forEach(function (el) {
    el.addEventListener('click', closeSearchDrawer);
  });
  document.querySelectorAll('[data-action="open-cart"]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      e.preventDefault();
      openCartDrawer();
    });
  });
  document.querySelectorAll('[data-action="close-cart"]').forEach(function (el) {
    el.addEventListener('click', closeCartDrawer);
  });
  document.querySelectorAll('[data-action="open-account"]').forEach(function (el) {
    el.addEventListener('click', openAccountModal);
  });
  document.querySelectorAll('[data-action="close-account"]').forEach(function (el) {
    el.addEventListener('click', closeAccountModal);
  });
  document.querySelectorAll('[data-action="close-spec-modal"]').forEach(function (el) {
    el.addEventListener('click', closeSpecModal);
  });
  document.querySelectorAll('[data-action="mobile-open-account"]').forEach(function (el) {
    el.addEventListener('click', function () {
      setMobileMenu(false);
      openAccountModal();
    });
  });
  document.querySelectorAll('[data-action="mobile-open-cart"]').forEach(function (el) {
    el.addEventListener('click', function () {
      setMobileMenu(false);
      openCartDrawer();
    });
  });

  document.querySelectorAll('[data-add-product]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      var isCustomizer =
        typeof window.parent !== 'undefined' &&
        typeof window.parent.wp !== 'undefined' &&
        typeof window.parent.wp.customize !== 'undefined';
      if (isCustomizer) {
        // Inside Customizer, clicking product image opens Media Uploader and clicking text edits inline
        return;
      }
      e.stopPropagation();
      var productId = el.getAttribute('data-add-product');
      var product = findProductById(productId);
      if (product) handleSelectProductForCart(product);
    });
  });

  var toggleOemBtn = document.getElementById('ftn-toggle-oem-note');
  var toggleOemLabel = document.getElementById('ftn-toggle-oem-note-label');
  var oemNoteBox = document.getElementById('ftn-oem-note-box');
  var oemNoteInput = document.getElementById('ftn-oem-note-input');

  if (toggleOemBtn && oemNoteBox) {
    toggleOemBtn.addEventListener('click', function () {
      oemNoteBox.classList.toggle('hidden');
    });
  }
  if (oemNoteInput && toggleOemLabel) {
    oemNoteInput.addEventListener('input', function () {
      toggleOemLabel.textContent = oemNoteInput.value.trim()
        ? 'EDIT OEM BRANDING'
        : uiStrings.cart_oem_btn || 'CONFIGURE OEM';
    });
  }

  var toggleBriefBtn = document.getElementById('ftn-toggle-project-brief');
  var toggleBriefLabel = document.getElementById('ftn-toggle-project-brief-label');
  var briefInput = document.getElementById('ftn-project-brief-input');
  if (toggleBriefBtn && briefInput) {
    toggleBriefBtn.addEventListener('click', function () {
      var isHidden = briefInput.classList.toggle('hidden');
      if (toggleBriefLabel) {
        toggleBriefLabel.textContent = isHidden
          ? uiStrings.cart_brief_add_text || 'Add project / studio brief'
          : 'Hide project brief';
      }
    });
  }

  var submitRfqBtn = document.getElementById('ftn-submit-rfq-btn');
  if (submitRfqBtn) {
    submitRfqBtn.addEventListener('click', function () {
      closeCartDrawer();
      openAccountModal();
    });
  }

  var b2bForm = document.getElementById('ftn-b2b-enquiry-form');
  var b2bCompany = document.getElementById('ftn-b2b-company');
  var b2bEmail = document.getElementById('ftn-b2b-email');
  var b2bSuccessMsg = document.getElementById('ftn-b2b-success-msg');
  var b2bSubmitBtn = document.getElementById('ftn-b2b-submit-btn');

  if (b2bForm) {
    b2bForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var comp = b2bCompany ? b2bCompany.value.trim() : '';
      var mail = b2bEmail ? b2bEmail.value.trim() : '';
      if (comp && mail) {
        if (b2bSuccessMsg) {
          b2bSuccessMsg.textContent =
            '✓ B2B RFQ registered for ' +
            comp +
            '. Our engineering desk will reach out shortly.';
          b2bSuccessMsg.classList.remove('hidden');
        }
        if (b2bSubmitBtn) {
          b2bSubmitBtn.textContent = 'ENQUIRY RECEIVED ✓';
        }
      }
    });
  }

  window.FTN_REFRESH_UI = function () {
    setCraftStep(currentCraftIdx);
    setBenchmarkQuote(currentQuoteIdx);
    renderCart();
    if (searchDrawer && !searchDrawer.classList.contains('hidden')) {
      renderSearchResults(searchInput ? searchInput.value : '');
    }
  };

  renderCart();
})();
