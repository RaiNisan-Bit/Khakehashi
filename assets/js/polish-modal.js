/**
 * Khakehashi Educational Tours — Accessible Photo Lightbox Modal
 *
 * Handles gallery and marquee lightbox navigation, keyboard focus trapping,
 * image preloading, and touch swipe gestures.
 *
 * @package Khakehashi_Educational_Tours
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

(function(){
  'use strict';

  /* === DOM Ready Helper === */
  function ready(fn){
    if(document.readyState !== 'loading'){ fn(); }
    else { document.addEventListener('DOMContentLoaded', fn); }
  }

  /* === Lightbox Initialization === */
  ready(function(){
    var triggers = Array.prototype.slice.call(
      document.querySelectorAll('.kh-lightbox-trigger,[data-lightbox]')
    );
    if(!triggers.length){ return; }

    var overlay = document.createElement('div');
    overlay.className = 'kh-modal-overlay';
    overlay.setAttribute('role', 'dialog');
    overlay.setAttribute('aria-modal', 'true');
    overlay.setAttribute('aria-label', 'Photo viewer');
    overlay.innerHTML =
      '<div class="kh-modal">' +
        '<div class="kh-modal-stage">' +
          '<span class="kh-modal-counter" aria-live="polite"></span>' +
          '<button type="button" class="kh-modal-close" aria-label="Close photo viewer"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>' +
          '<button type="button" class="kh-modal-prev" aria-label="Previous photo"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>' +
          '<img alt="">' +
          '<button type="button" class="kh-modal-next" aria-label="Next photo"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>' +
        '</div>' +
        '<div class="kh-modal-caption-bar">' +
          '<div class="kh-modal-title"></div>' +
          '<div class="kh-modal-caption"></div>' +
        '</div>' +
      '</div>';
    document.body.appendChild(overlay);

    var modal = overlay.querySelector('.kh-modal');
    var img = overlay.querySelector('img');
    var counterEl = overlay.querySelector('.kh-modal-counter');
    var captionBar = overlay.querySelector('.kh-modal-caption-bar');
    var titleEl = overlay.querySelector('.kh-modal-title');
    var capEl = overlay.querySelector('.kh-modal-caption');
    var closeBtn = overlay.querySelector('.kh-modal-close');
    var prevBtn = overlay.querySelector('.kh-modal-prev');
    var nextBtn = overlay.querySelector('.kh-modal-next');

    var activeItems = [];
    var currentIndex = 0;
    var lastFocus = null;
    var touchStartX = 0;
    var touchStartY = 0;

    function extractItem(el){
      var innerImg = el.querySelector('img');
      var src = el.getAttribute('data-full') || el.getAttribute('data-lightbox') || (innerImg ? innerImg.src : '');
      var title = el.getAttribute('data-title') || '';
      var caption = el.getAttribute('data-caption') || (!title && innerImg ? innerImg.alt : '');
      var alt = el.getAttribute('data-alt') || title || caption || '';
      return { src: src, title: title, caption: caption, alt: alt };
    }

    function preload(idx){
      if(activeItems.length <= 1){ return; }
      var item = activeItems[(idx + activeItems.length) % activeItems.length];
      if(item && item.src){
        var pre = new Image();
        pre.src = item.src;
      }
    }

    function render(idx){
      if(!activeItems.length){ return; }
      currentIndex = (idx + activeItems.length) % activeItems.length;
      var item = activeItems[currentIndex];
      var multi = activeItems.length > 1;

      img.removeAttribute('src');
      img.alt = item.alt;
      img.src = item.src;

      titleEl.textContent = item.title;
      titleEl.style.display = item.title ? '' : 'none';

      capEl.textContent = item.caption;
      capEl.style.display = item.caption ? '' : 'none';

      captionBar.style.display = (item.title || item.caption) ? '' : 'none';

      counterEl.textContent = multi ? (currentIndex + 1) + ' / ' + activeItems.length : '';
      counterEl.style.display = multi ? '' : 'none';
      prevBtn.style.display = multi ? '' : 'none';
      nextBtn.style.display = multi ? '' : 'none';

      if(multi){
        preload(currentIndex + 1);
        preload(currentIndex - 1);
      }
    }

    function openFromTrigger(trigger){
      var group = trigger.getAttribute('data-lightbox-group');
      var groupTriggers;
      if(group){
        groupTriggers = triggers.filter(function(el){
          return el.getAttribute('data-lightbox-group') === group && el.getAttribute('data-lightbox-clone') !== '1' && !el.classList.contains('hidden');
        });
      } else {
        groupTriggers = [trigger];
      }

      activeItems = groupTriggers.map(extractItem);
      var startIdx = groupTriggers.indexOf(trigger);
      if(startIdx < 0){
        var idxAttr = parseInt(trigger.getAttribute('data-gallery-index'), 10);
        startIdx = (!isNaN(idxAttr) && idxAttr >= 0 && idxAttr < groupTriggers.length) ? idxAttr : 0;
      }
      currentIndex = startIdx;

      lastFocus = trigger.getAttribute('data-lightbox-clone') === '1' && groupTriggers[currentIndex]
        ? groupTriggers[currentIndex]
        : document.activeElement;
      render(currentIndex);
      overlay.classList.add('is-open');
      document.body.style.overflow = 'hidden';
      closeBtn.focus();
    }

    function close(){
      overlay.classList.remove('is-open');
      document.body.style.overflow = '';
      img.removeAttribute('src');
      img.alt = '';
      activeItems = [];
      if(lastFocus && typeof lastFocus.focus === 'function'){
        try { lastFocus.focus({ preventScroll: true }); } catch (e) { lastFocus.focus(); }
      }
    }

    function next(){ if(activeItems.length > 1){ render(currentIndex + 1); } }
    function prev(){ if(activeItems.length > 1){ render(currentIndex - 1); } }

    triggers.forEach(function(t){
      t.addEventListener('click', function(e){
        e.preventDefault();
        openFromTrigger(t);
      });
    });

    closeBtn.addEventListener('click', close);
    prevBtn.addEventListener('click', function(e){ e.stopPropagation(); prev(); });
    nextBtn.addEventListener('click', function(e){ e.stopPropagation(); next(); });

    overlay.addEventListener('click', function(e){
      if(e.target === overlay){ close(); }
    });

    document.addEventListener('keydown', function(e){
      if(!overlay.classList.contains('is-open')){ return; }
      if(e.key === 'Escape'){ close(); }
      else if(e.key === 'ArrowRight'){ e.preventDefault(); next(); }
      else if(e.key === 'ArrowLeft'){ e.preventDefault(); prev(); }
      else if(e.key === 'Tab'){
        var focusables = Array.prototype.slice.call(
          modal.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])')
        ).filter(function(el){
          return !el.disabled && el.offsetParent !== null;
        });
        if(!focusables.length){ return; }
        var first = focusables[0];
        var last = focusables[focusables.length - 1];
        if(e.shiftKey){
          if(document.activeElement === first || !modal.contains(document.activeElement)){
            e.preventDefault();
            last.focus();
          }
        } else {
          if(document.activeElement === last || !modal.contains(document.activeElement)){
            e.preventDefault();
            first.focus();
          }
        }
      }
    });

    modal.addEventListener('touchstart', function(e){
      if(!e.changedTouches || !e.changedTouches.length){ return; }
      touchStartX = e.changedTouches[0].clientX;
      touchStartY = e.changedTouches[0].clientY;
    }, { passive: true });

    modal.addEventListener('touchend', function(e){
      if(activeItems.length <= 1 || !e.changedTouches || !e.changedTouches.length){ return; }
      var dx = e.changedTouches[0].clientX - touchStartX;
      var dy = e.changedTouches[0].clientY - touchStartY;
      if(Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy)){
        if(dx < 0){ next(); }
        else { prev(); }
      }
    }, { passive: true });
  });
})();
