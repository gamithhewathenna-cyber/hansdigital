/* UI interactions for the v2 design (jQuery) */
(function ($) {
  'use strict';

  $(function () {
    var $html = $(document.documentElement);

    // Dark / light mode (remembered in this browser)
    $('#theme-toggle').on('click', function () {
      var next = $html.attr('data-theme') === 'dark' ? 'light' : 'dark';
      $html.attr('data-theme', next);
      try { localStorage.setItem('hw-theme', next); } catch (e) {}
    });

    // Mobile menu
    var $menu = $('#navlinks');
    $('#menu-btn').on('click', function () {
      var open = !$menu.hasClass('open');
      $menu.toggleClass('open', open);
      $(this).attr('aria-expanded', String(open));
    });
    $menu.on('click', 'a', function () {
      $menu.removeClass('open');
      $('#menu-btn').attr('aria-expanded', 'false');
    });

    // Approach accordion (one row open at a time)
    $('.acc-btn').on('click', function () {
      var $item = $(this).closest('.acc-item');
      var wasOpen = $item.hasClass('open');
      $('.acc-item.open').not($item).removeClass('open')
        .find('.acc-btn').attr('aria-expanded', 'false').end()
        .find('.acc-panel').stop(true).slideUp(250);
      $item.toggleClass('open', !wasOpen);
      $(this).attr('aria-expanded', String(!wasOpen));
      $item.find('.acc-panel').stop(true)[wasOpen ? 'slideUp' : 'slideDown'](250);
    });

    // Show "Follow me on" only when at least one social/email link is configured
    // (site.js un-hides configured links first)
    if ($('#follow [data-contact]').filter(function () { return !this.hidden; }).length) {
      $('#follow').prop('hidden', false);
    }
  });
})(jQuery);
