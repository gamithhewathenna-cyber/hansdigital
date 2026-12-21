/* Shared site behaviour (all pages) — jQuery version */
(function ($) {
  'use strict';

  var cfg = window.SITE_CONFIG || {};
  window.dataLayer = window.dataLayer || [];

  // Analytics helper
  window.track = function (event, params) {
    window.dataLayer.push($.extend({ event: event }, params || {}));
  };

  // Google Tag Manager (only when a valid ID is set)
  if (/^GTM-[A-Z0-9]+$/.test(cfg.gtmId || '')) {
    window.dataLayer.push({ 'gtm.start': Date.now(), event: 'gtm.js' });
    $('<script>', {
      async: true,
      src: 'https://www.googletagmanager.com/gtm.js?id=' + encodeURIComponent(cfg.gtmId)
    }).appendTo('head');
  }

  // Only allow https:// links from config
  function safeHttps(value) {
    try {
      var u = new URL(value);
      return u.protocol === 'https:' ? u.href : null;
    } catch (e) {
      return null;
    }
  }
  window.safeHttps = safeHttps;

  // UTM / landing-page attribution, kept for the browser session
  var attribKeys = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'];
  try {
    var params = new URLSearchParams(location.search);
    var saved = JSON.parse(sessionStorage.getItem('hans-attribution') || 'null');
    var hasUtm = attribKeys.some(function (k) { return params.has(k); });
    if (!saved || hasUtm) {
      var at = {
        landing_page: location.pathname,
        referrer: document.referrer ? new URL(document.referrer).origin : ''
      };
      $.each(attribKeys, function (_, k) {
        if (params.has(k)) at[k] = params.get(k).slice(0, 200);
      });
      sessionStorage.setItem('hans-attribution', JSON.stringify(at));
    }
  } catch (e) {}

  window.getAttribution = function () {
    try {
      return JSON.parse(sessionStorage.getItem('hans-attribution') || '{}');
    } catch (e) {
      return {};
    }
  };

  $(function () {
    var page = $('body').data('page');

    // Track audit CTA clicks
    $('[data-audit]').on('click', function () {
      track('performance_audit_cta_click', {
        cta_location: $(this).data('audit'),
        page_location: location.origin + location.pathname
      });
    });

    // Contact links (hidden until configured)
    $('[data-contact]').each(function () {
      var $a = $(this);
      var k = $a.data('contact');
      var url = k === 'email' && /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(cfg.email || '')
        ? 'mailto:' + cfg.email
        : safeHttps(cfg[k]);
      if (url) {
        $a.attr('href', url).prop('hidden', false).on('click', function () {
          track(k === 'email' ? 'email_click' : 'social_link_click', { link_type: k });
        });
      }
    });

    // Portrait photo (replaces each HW. placeholder once it loads)
    if (cfg.photo) {
      $('[data-portrait]').each(function () {
        var $box = $(this);
        var $img = $('<img>', { alt: 'Hans Wickramasinghe, digital marketing consultant' });
        $img.on('load', function () {
          // has-photo removes the yellow placeholder shapes (see style.css)
          $box.empty().append($img).addClass('has-photo').parent().addClass('has-photo');
        });
        $img.attr('src', cfg.photo);
      });
    }

    // Booking button (only when a booking URL is set)
    var $booking = $('#booking-widget');
    var bookingUrl = safeHttps(cfg.bookingUrl);
    if ($booking.length && bookingUrl) {
      var $btn = $('<a>', {
        'class': 'btn',
        href: bookingUrl,
        target: '_blank',
        rel: 'noopener noreferrer',
        text: 'Choose a date and time ↗'
      }).on('click', function () { track('book_a_call_click'); });
      $booking.empty().append(
        $('<p>').text('Choose a convenient time using my live booking calendar.'),
        $btn
      );
    }

    // Canonical link + structured data (when the live site URL is set)
    var siteUrl = safeHttps(cfg.siteUrl);
    if (siteUrl) {
      var paths = { home: '/', audit: '/audit.php', booking: '/booking.php', privacy: '/privacy.php' };
      var canonical = new URL(paths[page] || '/', siteUrl).href;
      $('<link>', { rel: 'canonical', href: canonical }).appendTo('head');
      if (page === 'home') {
        var data = {
          '@context': 'https://schema.org',
          '@type': 'Person',
          name: 'Hans Wickramasinghe',
          jobTitle: 'Digital Marketing Consultant',
          url: canonical,
          workLocation: { '@type': 'Place', name: 'Brisbane, Queensland, Australia' }
        };
        $('<script>', { type: 'application/ld+json' }).text(JSON.stringify(data)).appendTo('head');
      }
    }

    // Footer year
    $('#year').text(new Date().getFullYear());
  });
})(jQuery);
