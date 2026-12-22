/* Performance Audit: 6-question flow (jQuery version).
   Questions 1–4 must match includes/questions.php (the server only accepts those answers). */
(function ($) {
  'use strict';

  $(function () {
    var $root = $('#audit');
    if (!$root.length) return;

    var cfg = window.SITE_CONFIG || {};
    var ONE = 'Select the most relevant answer.';

    var qs = [
      { id: 'business_type', title: 'What type of business do you run?', help: ONE,
        options: ['Local service business or tradie', 'Retail or ecommerce', 'Restaurant or hospitality', 'Professional services', 'Startup or technology business', 'Charity or sports club', 'Other'] },
      { id: 'objective', title: 'What would you like your business to achieve?', help: ONE,
        options: ['More calls and enquiries', 'More sales or bookings', 'Greater brand awareness', 'Better visibility on Google and AI search', 'Better returns from advertising'] },
      { id: 'channels', title: 'How are you currently marketing your business?', help: 'Select all that apply.', multi: true,
        options: ['Google Ads', 'Facebook or Instagram Ads', 'SEO and organic search', 'Social media content', 'Word of mouth and referrals', "I'm not actively marketing my business", "I'm not sure"],
        // These two can't be combined with the other answers
        exclusive: ["I'm not actively marketing my business", "I'm not sure"] },
      { id: 'challenge', title: "What's your biggest marketing challenge right now?", help: ONE,
        options: ["I'm not reaching enough potential customers", "I'm getting clicks but not enough enquiries", "My enquiries aren't turning into sales", "I'm spending money without knowing what works", 'My competitors are more visible online', "I don't know where to start"] },
      { id: 'about', title: 'Tell me a little about yourself.',
        fields: [
          { key: 'name', label: 'Full name', placeholder: 'Your full name', type: 'text', auto: 'name', max: 120 },
          { key: 'business', label: 'Business name', placeholder: 'Your business name', type: 'text', auto: 'organization', max: 200 }
        ] },
      { id: 'contact', title: 'Where can I reach you?', final: true,
        fields: [
          { key: 'email', label: 'Email address', placeholder: 'Your email address', type: 'email', auto: 'email', max: 254 },
          { key: 'phone', label: 'Phone number', placeholder: 'Your phone number', type: 'tel', auto: 'tel', max: 60 }
        ] }
    ];
    var TOTAL = qs.length;
    var SEND_LABEL = 'Get My Free Performance Audit';

    var step = 0;
    var answers = {};
    var contact = { name: '', business: '', email: '', phone: '' };
    var pending = false;
    var tracked = {};
    var finished = false;

    // Popup (every page except audit.php) or the audit page itself
    var $modal = $('#audit-modal');
    var inModal = $modal.length > 0 && $.contains($modal[0], $root[0]);
    var introHtml = $root.html();
    var lastFocus = null;

    function resetAudit() {
      step = 0; answers = {}; contact = { name: '', business: '', email: '', phone: '' };
      pending = false; tracked = {}; finished = false;
      $root.html(introHtml);
    }

    function openModal() {
      if (!inModal) return;
      if (finished) resetAudit();
      lastFocus = document.activeElement;
      $modal.prop('hidden', false);
      $('html').addClass('audit-open');
      requestAnimationFrame(function () { $modal.addClass('is-open'); });
      var $first = $root.find('h2[tabindex], #start-audit').first();
      setTimeout(function () { ($first[0] || $root[0]).focus({ preventScroll: true }); }, 60);
      track('performance_audit_popup_open');
    }

    function closeModal() {
      if (!inModal || $modal.prop('hidden')) return;
      $modal.removeClass('is-open');
      $('html').removeClass('audit-open');
      setTimeout(function () { $modal.prop('hidden', true); }, 300);
      if (lastFocus && lastFocus.focus) lastFocus.focus({ preventScroll: true });
    }

    if (inModal) {
      // Any link to the audit page opens the popup instead (Ctrl/Cmd-click still opens the page)
      $(document).on('click', 'a[href="audit.php"], a[href$="/audit.php"], a[href$="/performance-audit"]', function (e) {
        if (e.ctrlKey || e.metaKey || e.shiftKey || e.button === 1) return;
        e.preventDefault();
        $('#navlinks').removeClass('open');
        openModal();
      });
      $modal.on('click', '[data-audit-close]', closeModal);
      $(document).on('keydown', function (e) {
        if ($modal.prop('hidden')) return;
        if (e.key === 'Escape') closeModal();
        // Keep keyboard focus inside the popup
        if (e.key === 'Tab') {
          var $f = $modal.find('button, a[href], input, textarea, select').filter(':visible:not(:disabled)');
          if (!$f.length) return;
          var first = $f[0], last = $f[$f.length - 1];
          if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
          else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
        }
      });
      if (location.hash === '#performance-audit') openModal();
    }

    function el(tag, cls, text) {
      var $n = $('<' + tag + '>');
      if (cls) $n.addClass(cls);
      if (text != null) $n.text(text);
      return $n;
    }

    function btn(text, cls, fn) {
      return el('button', cls, text).attr('type', 'button').on('click', fn);
    }

    function record() {
      if (!tracked[step]) {
        tracked[step] = true;
        track('performance_audit_question_completed', { question_number: step + 1, question_id: qs[step].id });
      }
    }

    function next() {
      record();
      step++;
      render(true);
    }

    function back() {
      if (pending) return;
      step--;
      render(true);
    }

    // Has the current question been answered?
    function answered() {
      var q = qs[step];
      if (q.multi) return (answers[q.id] || []).length > 0;
      return !!answers[q.id];
    }

    function renderOptions(q, $continue) {
      var $group = el('div', 'options' + (q.multi ? ' multi' : '')).attr({ role: 'group', 'aria-label': q.title });

      $.each(q.options, function (_, value) {
        var selected = q.multi ? $.inArray(value, answers[q.id] || []) > -1 : answers[q.id] === value;
        var $b = btn('', 'option' + (selected ? ' selected' : ''), function () {
          if (q.multi) {
            var old = answers[q.id] || [];
            if ($.inArray(value, old) > -1) {
              answers[q.id] = $.grep(old, function (x) { return x !== value; });
            } else if ($.inArray(value, q.exclusive) > -1) {
              answers[q.id] = [value];
            } else {
              answers[q.id] = $.grep(old, function (x) { return $.inArray(x, q.exclusive) === -1; }).concat(value);
            }
          } else {
            answers[q.id] = value;
          }
          // Update the buttons in place (keeps keyboard focus where it is)
          $group.children('.option').each(function () {
            var v = $(this).data('value');
            var on = q.multi ? $.inArray(v, answers[q.id]) > -1 : answers[q.id] === v;
            $(this).toggleClass('selected', on).attr('aria-pressed', String(on));
          });
          $continue.prop('disabled', !answered());
        });
        $b.attr({ 'data-value': value, 'aria-pressed': String(selected) }).data('value', value);
        $b.append(el('span', 'dot').attr('aria-hidden', 'true'), el('span', '', value));
        $group.append($b);
      });

      $root.append($group);
    }

    function fieldsValid(q) {
      var ok = true;
      $.each(q.fields, function (_, f) { if ($.trim(contact[f.key]) === '') ok = false; });
      return ok;
    }

    function validPhone(v) {
      return /^[0-9+()\s-]+$/.test(v) && v.replace(/\D/g, '').length >= 8;
    }

    function finish() {
      track('generate_lead', { lead_type: 'performance_audit', form_name: 'performance_audit_form' });
      var $h = el('h2', '', 'Thanks for telling me about your business.').attr('tabindex', -1);
      var photo = typeof cfg.photo === 'string' && cfg.photo.indexOf('assets/uploads/') === 0 ? cfg.photo : '';
      var $sign = el('div', 'audit-sign').append(
        photo ? $('<img>', { src: photo, alt: '', width: 56, height: 56 }) : el('span', 'audit-sign-logo', 'HW').attr('aria-hidden', 'true'),
        el('span').append(el('strong', '', 'Hans Wickramasinghe'), el('small', '', 'CEO & Chief Strategist, Hans Digital'))
      );
      var $talk = el('div', 'audit-talk').append(
        el('h3', '', 'Prefer to talk things through?'),
        el('p', '', "Alternatively, book a free discovery session with me. Let's discuss your business, your challenges and how I can help."),
        $('<a>', { 'class': 'btn', href: 'booking.php' }).text('Book Your Free Discovery Session ').append(el('span', 'ic', '↗').attr('aria-hidden', 'true'))
          .on('click', function () { track('book_a_call_click', { location: 'audit_thank_you' }); }),
        el('p', 'audit-talk-note', 'No commitment. No obligation.')
      );
      $root.empty().addClass('is-done').append(
        el('p', 'audit-done-badge').append(el('span', '', '✓').attr('aria-hidden', 'true'), document.createTextNode(' Request received')),
        $h,
        el('p', '', "I'll review your information to better understand your business, current marketing activities and potential opportunities. I'll be in touch to discuss what could work better for you."),
        $sign,
        $talk
      );
      if (inModal) $root.append(btn('Close', 'audit-close-link', closeModal));
      $h.trigger('focus');
      if (inModal) $modal.find('.audit-modal-scroll').scrollTop(0);
      pending = false;
      finished = true;
    }

    function submit($send, $error) {
      if (pending) return;
      function fail(message) {
        $error.text(message || 'Unable to submit. Please try again.');
        $send.prop('disabled', false).text(SEND_LABEL);
        pending = false;
      }
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test($.trim(contact.email))) return fail('Please enter a valid email address.');
      if (!validPhone($.trim(contact.phone))) return fail('Please enter a valid phone number.');

      pending = true;
      $send.prop('disabled', true).text('Sending…');
      $error.text('');
      record();
      track('performance_audit_complete');

      if (!cfg.auditEndpoint) return fail('The audit submission service is not configured yet. Your answers are still here.');

      $.ajax({
        url: cfg.auditEndpoint,
        method: 'POST',
        contentType: 'application/json',
        dataType: 'json',
        data: JSON.stringify({
          answers: answers,
          contact: { name: $.trim(contact.name), business: $.trim(contact.business), email: $.trim(contact.email), phone: $.trim(contact.phone) },
          attribution: getAttribution(),
          company_fax: $root.find('#company_fax').val() || ''
        })
      }).done(function (data) {
        if (!data || !data.ok) return fail(data && data.message);
        finish();
      }).fail(function (xhr) {
        fail(xhr.responseJSON && xhr.responseJSON.message);
      });
    }

    function render(focus) {
      var q = qs[step];
      $root.empty().removeClass('is-done');

      var $meta = el('div', 'progress-meta').append(el('span', '', 'Free Digital Performance Audit'), el('span', '', 'Question ' + (step + 1) + ' of ' + TOTAL));
      var $bar = el('div', 'progress').attr({
        role: 'progressbar',
        'aria-label': 'Question progress',
        'aria-valuemin': '0',
        'aria-valuemax': String(TOTAL),
        'aria-valuenow': String(step + 1)
      }).append(el('div').css('width', ((step + 1) / TOTAL * 100) + '%'));
      var $heading = el('h2', '', q.title).attr('tabindex', -1);
      $root.append($meta, $bar, $heading);
      if (q.help) $root.append(el('p', 'audit-help', q.help));

      var $controls = el('div', 'controls' + (step === 0 ? ' first' : ''));
      if (step > 0) $controls.append(btn('← Back', 'back', back));

      if (q.options) {
        var $continue = btn('Continue →', 'btn', next).prop('disabled', !answered());
        renderOptions(q, $continue);
        $controls.append($continue);
        $root.append($controls);
      } else {
        // Text fields (questions 5 and 6): a real form so Enter works
        var $form = el('form').attr('novalidate', true);
        $.each(q.fields, function (_, f) {
          var $i = el('input').attr({
            id: 'audit-' + f.key, name: f.key, type: f.type, maxlength: f.max,
            placeholder: f.placeholder, autocomplete: f.auto, required: true
          }).val(contact[f.key]).on('input', function () {
            contact[f.key] = $(this).val();
            $submit.prop('disabled', !fieldsValid(q));
          });
          $form.append(el('div', 'field').append(el('label', '', f.label).attr('for', 'audit-' + f.key), $i));
        });

        var $error = el('p', 'error').attr('role', 'alert');
        var $submit = el('button', 'btn', q.final ? SEND_LABEL : 'Continue →').attr('type', 'submit').prop('disabled', !fieldsValid(q));

        if (q.final) {
          // Spam honeypot (hidden from people)
          $form.append(el('div', 'sr-only').attr('aria-hidden', 'true').append(
            el('label', '', 'Leave this field blank').attr('for', 'company_fax'),
            el('input').attr({ id: 'company_fax', tabindex: -1, autocomplete: 'off' })
          ));
          $form.append(el('p', 'privacy').append(
            document.createTextNode('Your details will be used to contact you about your free performance audit. '),
            el('a', '', 'Privacy Policy').attr({ href: 'privacy.php', target: '_blank', rel: 'noopener' })
          ));
        }
        $controls.append($submit);
        $form.append($controls, $error);
        $form.on('submit', function (e) {
          e.preventDefault();
          if (!fieldsValid(q)) { $error.text('Please fill in both fields.'); return; }
          if (q.final) submit($submit, $error);
          else next();
        });
        $root.append($form);
      }

      if (focus) {
        $heading[0].focus({ preventScroll: true });
        if (inModal) $modal.find('.audit-modal-scroll').scrollTop(0);
        else if ($root[0].getBoundingClientRect().top < 0) $root[0].scrollIntoView({ block: 'start' });
      }
    }

    // Delegated, because the start screen is put back by showIntro()/resetAudit()
    $root.on('click', '#start-audit', function () {
      track('performance_audit_start');
      render(true);
    });
  });
})(jQuery);
