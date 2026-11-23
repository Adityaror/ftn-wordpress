/**
 * FIX THE NOISE — Customizer Direct On-Page Visual Editor & Image/Video Manager
 * Matches hcm-theme UX:
 * 1) Every [data-ftn-setting] text element is directly contenteditable="true" on the page
 *    with cyan dashed hover outline (#00b9e4) and yellow focus outline (#fedb00).
 * 2) Typing syncs directly to window.parent.wp.customize(key).set(val) -> Publish button.
 * 3) Clicking any photo or hero video area (.ftn-editable-image-container) focuses its
 *    control in the left sidebar ("Website Images & Media") and opens the Media Uploader.
 */
(function () {
  'use strict';

  function initInlineEditor() {
    var isCustomizer =
      typeof window.parent !== 'undefined' &&
      typeof window.parent.wp !== 'undefined' &&
      typeof window.parent.wp.customize !== 'undefined';

    if (!isCustomizer) return;

    var customize = window.parent.wp.customize;

    // 1. Inject exact hcm-inline-editor hover & focus outline styling
    if (!document.getElementById('ftn-inline-editor-styles')) {
      var style = document.createElement('style');
      style.id = 'ftn-inline-editor-styles';
      style.textContent = [
        '.ftn-editable {',
        '  transition: outline 0.15s ease, background-color 0.15s ease;',
        '  cursor: text !important;',
        '}',
        '.ftn-editable:hover {',
        '  outline: 2px dashed #00b9e4 !important;',
        '  outline-offset: 3px;',
        '  background-color: rgba(0, 185, 228, 0.08) !important;',
        '  border-radius: 4px;',
        '}',
        '.ftn-editable:focus {',
        '  outline: 2px solid #fedb00 !important;',
        '  outline-offset: 3px;',
        '  background-color: rgba(254, 219, 0, 0.12) !important;',
        '  border-radius: 4px;',
        '}',
        '.ftn-editable-image-container {',
        '  cursor: pointer;',
        '}',
      ].join('\n');
      document.head.appendChild(style);
    }

    // 2. Sync any runtime value changes into window.FTN_DATA for dynamic components
    function syncValueIntoRuntimeData(key, val) {
      if (!window.FTN_DATA) return;
      var d = window.FTN_DATA;

      var craftMatch = key.match(/^craft_s([1-4])_(tab_label|heading|description|image)$/);
      if (craftMatch && Array.isArray(d.craftTimelineSteps)) {
        var idx = parseInt(craftMatch[1], 10) - 1;
        var step = d.craftTimelineSteps[idx];
        if (step) {
          if (craftMatch[2] === 'tab_label') step.tabLabel = val;
          if (craftMatch[2] === 'heading') step.heading = val;
          if (craftMatch[2] === 'description') step.description = val;
          if (craftMatch[2] === 'image') step.imageUrl = val;
        }
      }

      var benchMatch = key.match(/^bench_([1-4])_(badge|caption|quote|attribution)$/);
      if (benchMatch && Array.isArray(d.industryEndorsements)) {
        var bIdx = parseInt(benchMatch[1], 10) - 1;
        var item = d.industryEndorsements[bIdx];
        if (item) {
          if (benchMatch[2] === 'badge') item.metricBadge = val;
          if (benchMatch[2] === 'caption') item.metricCaption = val;
          if (benchMatch[2] === 'quote') item.quote = val;
          if (benchMatch[2] === 'attribution') item.attribution = val;
        }
      }

      var prodMatch = key.match(
        /^prod_([a-z0-9_]+)_(title|primary_image|hover_image|spec_badge|shielding_tag|net_weight|price_formatted|sub_spec)$/
      );
      if (prodMatch && Array.isArray(d.discoverTabs)) {
        var pKey = prodMatch[1].replace(/_/g, '-');
        var propMap = {
          title: 'title',
          primary_image: 'primaryImage',
          hover_image: 'hoverImage',
          spec_badge: 'specBadge',
          shielding_tag: 'shieldingTag',
          net_weight: 'netWeight',
          price_formatted: 'priceFormatted',
          sub_spec: 'subSpec',
        };
        var prop = propMap[prodMatch[2]];
        d.discoverTabs.forEach(function (tab) {
          if (!Array.isArray(tab.products)) return;
          tab.products.forEach(function (prod) {
            if (prod.id === 'ftn-' + pKey && prop) {
              prod[prop] = val;
            }
          });
        });
      }

      if (d.uiStrings && key in d.uiStrings) {
        d.uiStrings[key] = val;
      }
    }

    // 3. Make every [data-ftn-setting] element directly editable in-place (like hcm-editable)
    function makeEditable(el) {
      if (!el || el.tagName === 'OPTION') return;
      if (el.dataset.ftnInlineBound === '1') return;
      el.dataset.ftnInlineBound = '1';

      el.classList.add('ftn-editable');
      el.setAttribute('contenteditable', 'true');
      el.setAttribute('spellcheck', 'false');

      // Clicking editable text inside links/CTAs/cards places caret without triggering modals/navigation,
      // while tab/step switchers still switch cleanly so the user can edit their content!
      el.addEventListener('click', function (e) {
        if (el.tagName === 'A' || el.closest('a')) {
          e.preventDefault();
        }
        if (
          el.closest('[data-add-product]') ||
          el.closest('[data-action]') ||
          el.closest('.ftn-bento-card')
        ) {
          e.stopPropagation();
        }
      });

      function syncToCustomizer() {
        var key = el.getAttribute('data-ftn-setting');
        if (!key) return;
        var val = el.innerText.replace(/\r?\n/g, ' ').trim();
        syncValueIntoRuntimeData(key, val);

        if (customize.has(key)) {
          customize(key).set(val);
        } else {
          customize.create(key, val, { transport: 'postMessage' });
          customize(key).set(val);
        }
      }

      el.addEventListener('input', syncToCustomizer);
      el.addEventListener('blur', syncToCustomizer);
      el.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && el.tagName !== 'P') {
          e.preventDefault();
          el.blur();
        }
      });
    }

    function bindAllEditables() {
      document.querySelectorAll('[data-ftn-setting]').forEach(makeEditable);
    }

    bindAllEditables();

    // Re-bind editable attributes whenever dynamic containers (Cart/Search) re-render
    var observer = new MutationObserver(function () {
      bindAllEditables();
    });
    observer.observe(document.body, { childList: true, subtree: true });

    // 4. Image/Video Click -> Focus control in Left Sidebar ("Website Images & Media") & open Media Uploader
    function openImageControl(key, e) {
      if (e) {
        e.preventDefault();
        e.stopPropagation();
      }
      if (!key || !customize) return;

      if (customize.control && customize.control(key)) {
        customize.control(key).focus();

        setTimeout(function () {
          try {
            var ctrl = customize.control(key);
            if (ctrl && ctrl.container) {
              var uploadBtn = ctrl.container
                .find('.upload-button, .button-add-media, .change-image, button.upload')
                .first();
              if (uploadBtn && uploadBtn.length) {
                uploadBtn.trigger('click');
              }
            }
          } catch (err) {
            // ignore
          }
        }, 280);
      } else if (customize.section && customize.section('ftn_images_section')) {
        customize.section('ftn_images_section').focus();
      }
    }

    document.querySelectorAll('.ftn-editable-image-container').forEach(function (cont) {
      cont.addEventListener(
        'click',
        function (e) {
          // Skip if clicking inside editable text, links, buttons, or indicators
          if (
            e.target.closest('.ftn-editable') ||
            e.target.closest('[data-ftn-setting]') ||
            e.target.closest('a') ||
            e.target.closest('button') ||
            e.target.closest('[role="tab"]') ||
            e.target.closest('.ftn-hero-indicator') ||
            e.target.closest('.ftn-craft-step-btn') ||
            e.target.closest('.ftn-quote-card')
          ) {
            return;
          }
          var key = cont.getAttribute('data-ftn-img-key');
          if (key) {
            openImageControl(key, e);
          }
        },
        true
      );
    });

    // 5. Real-time live preview updates when media/settings change in left sidebar
    customize.each(function (setting) {
      setting.bind(function (newUrlOrVal) {
        var k = setting.id;
        syncValueIntoRuntimeData(k, newUrlOrVal);

        // Video update
        document.querySelectorAll('video[data-ftn-src="' + k + '"]').forEach(function (vid) {
          if (newUrlOrVal) {
            vid.classList.remove('hidden');
            vid.src = newUrlOrVal;
            vid.load();
            var p = vid.play();
            if (p && p.catch) p.catch(function () {});
          } else {
            vid.pause();
            vid.removeAttribute('src');
            vid.classList.add('hidden');
          }
        });

        // Poster update
        document.querySelectorAll('[data-ftn-poster="' + k + '"]').forEach(function (vid) {
          vid.setAttribute('poster', newUrlOrVal || '');
        });

        // Image src update
        document.querySelectorAll('img[data-ftn-src="' + k + '"]').forEach(function (img) {
          if (newUrlOrVal) img.src = newUrlOrVal;
        });

        // Background image update
        document.querySelectorAll('[data-ftn-bg="' + k + '"]').forEach(function (el) {
          if (newUrlOrVal) el.style.backgroundImage = 'url("' + newUrlOrVal + '")';
        });

        if (typeof window.FTN_REFRESH_UI === 'function') {
          window.FTN_REFRESH_UI();
        }
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initInlineEditor);
  } else {
    initInlineEditor();
  }
})();
