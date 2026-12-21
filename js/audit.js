/* Performance Audit — 9-question flow (jQuery version) */
(function ($) {
  'use strict';

  $(function () {
    var $root = $('#audit');
    if (!$root.length) return;

    var cfg = window.SITE_CONFIG || {};

    // [id, question, options (null = text field), helper text]
    var qs = [
      ['business_type', 'What type of business do you operate?', ['Local service business', 'Retail or ecommerce', 'Professional services', 'Hospitality or tourism', 'Healthcare or wellness', 'Education or training', 'Tech startup', 'Charity or not for profit', 'Sports club', 'Other']],
      ['objective', 'What is your main marketing objective?', ['Generate more enquiries or calls', 'Increase online sales', 'Increase bookings or store visits', 'Build brand awareness', 'Improve Google and AI visibility', 'Improve existing marketing performance', 'Not sure yet']],
      ['channels', 'Where are you currently marketing your business?', ['Google Ads', 'Facebook and Instagram Ads', 'LinkedIn Ads', 'TikTok Ads', 'Spotify Ads', 'SEO and organic search', 'Organic social media', 'Not currently doing digital marketing', 'Other'], 'Select all that apply.'],
      ['budget', 'What is your current monthly advertising investment?', ['Not currently spending', 'Under $500', '$500 to $1,499', '$1,500 to $2,999', '$3,000 to $4,999', '$5,000 to $9,999', '$10,000 or more', 'Prefer to discuss'], 'Advertising spend only, excluding management fees. All amounts in AUD.'],
      ['challenge', 'What is your biggest marketing challenge?', ['Not getting enough enquiries or sales', 'Advertising costs are too high', 'Getting poor quality leads', 'Website visitors are not converting', 'Competitors are more visible', 'Not sure what is working', "Don't know where to start", 'Other']],
      ['tracking', 'How confident are you in your marketing data?', ['Very confident. I track leads, sales and costs.', 'Somewhat confident. I track basic results.', "I receive reports but don't fully understand them.", "I don't have proper conversion tracking.", "I'm not sure."], 'Can you connect your marketing investment to actual business results?'],
      ['website', 'Where can I find your business online?', null, 'Share your website or social media page so I can take a closer look. Optional.'],
      ['goals', 'What would better marketing look like for your business?', null, 'Tell me what you would like to achieve over the next three to six months. Optional.'],
      ['contact', 'Where should I send your performance audit?', null, "Thanks for telling me about your business. I'll personally review your answers and identify practical opportunities for improvement."]
    ];

    var NONE = 'Not currently doing digital marketing';
    var SEND_LABEL = 'Send Me My Free Performance Audit ↗';
    var step = 0;
    var answers = {};
    var contact = { name: '', email: '', phone: '' };
    var pending = false;
    var tracked = {};
    var finished = false;

    // Popup (every page except audit.php) or the audit page itself
    var $modal = $('#audit-modal');
    var inModal = $modal.length > 0 && $.contains($modal[0], $root[0]);
    var introHtml = $root.html();
    var lastFocus = null;

    function showIntro() {
      $root.html(introHtml);
      $root.find('#start-audit')[0].focus({ preventScroll: true });
    }

    function resetAudit() {
      step = 0; answers = {}; contact = { name: '', email: '', phone: '' };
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
        track('performance_audit_question_completed', { question_number: step + 1, question_id: qs[step][0] });
      }
    }

    function next() {
      record();
      step++;
      render(true);
    }

    // Question 8 helper text changes with earlier answers
    function goalText() {
      if (answers.challenge === 'Getting poor quality leads') return 'What would an ideal customer or qualified enquiry look like? (Optional)';
      if (answers.challenge === 'Advertising costs are too high') return 'What would make your current marketing investment more worthwhile? (Optional)';
      if (answers.objective === 'Improve Google and AI visibility' || answers.challenge === 'Competitors are more visible') return 'What products, services or locations would you like to be discovered for? (Optional)';
      if (answers.business_type === 'Retail or ecommerce') return 'Are you looking to increase online sales, acquire customers or improve profitability? (Optional)';
      if (answers.budget === 'Not currently spending') return 'How would you like to attract new customers over the next few months? (Optional)';
      return qs[7][3];
    }

    function renderOptions(id, title, options) {
      var multi = step === 2;
      var $group = el('div', 'options' + (multi ? ' multi' : '')).attr({ role: 'group', 'aria-label': title });

      $.each(options, function (_, value) {
        var selected = multi ? $.inArray(value, answers[id] || []) > -1 : answers[id] === value;
        var $b = btn('', 'option' + (selected ? ' selected' : ''), function () {
          if (multi) {
            var old = answers[id] || [];
            if ($.inArray(value, old) > -1) {
              answers[id] = $.grep(old, function (x) { return x !== value; });
            } else if (value === NONE) {
              answers[id] = [NONE];
            } else {
              answers[id] = $.grep(old, function (x) { return x !== NONE; }).concat(value);
            }
            render();
            $root.find('.option').filter(function () { return $(this).data('value') === value; }).trigger('focus');
          } else {
            answers[id] = value;
            next();
          }
        });
        $b.attr({ 'data-value': value, 'aria-pressed': String(selected) }).data('value', value);
        $b.append(el('span', 'dot').attr('aria-hidden', 'true'), el('span', '', value));
        if (!multi) $b.append(el('span', 'chevron', '›').attr('aria-hidden', 'true'));
        $group.append($b);
      });

      $root.append($group);
    }

    function renderTextField(id) {
      var isWebsite = step === 6;
      var $input = el('textarea').attr({
        id: id,
        maxlength: isWebsite ? 1000 : 3000,
        placeholder: isWebsite ? 'https://yourbusiness.com.au' : 'Tell me what you would like to achieve…'
      }).val(answers[id] || '').on('input', function () { answers[id] = $(this).val(); });

      $root.append(
        el('div', 'field').append(
          el('label', '', isWebsite ? 'Website or social media links' : 'Your goals').attr('for', id),
          $input
        )
      );
    }

    function renderContactForm() {
      var $form = el('form');

      $.each([
        ['name', 'Full name', 'text', true],
        ['email', 'Email address', 'email', true],
        ['phone', 'Phone number (optional)', 'tel', false]
      ], function (_, f) {
        var key = f[0];
        var $i = el('input').attr({
          id: key,
          name: key,
          type: f[2],
          maxlength: key === 'name' ? 120 : key === 'email' ? 254 : 60,
          autocomplete: key === 'phone' ? 'tel' : key
        }).prop('required', f[3]).val(contact[key]).on('input', function () { contact[key] = $(this).val(); });
        $form.append(el('div', 'field').append(el('label', '', f[1]).attr('for', key), $i));
      });

      // Spam honeypot (hidden from people)
      var $honey = el('input').attr({ id: 'company_fax', tabindex: -1, autocomplete: 'off' });
      $form.append(
        el('div', 'sr-only').attr('aria-hidden', 'true').append(
          el('label', '', 'Leave this field blank').attr('for', 'company_fax'),
          $honey
        )
      );

      var $send = el('button', 'btn', SEND_LABEL).attr('type', 'submit');
      var $note = el('p', 'privacy').append(
        document.createTextNode('Your details will be used to respond to your request. Read the '),
        el('a', '', 'Privacy Policy').attr({ href: 'privacy.php', target: '_blank', rel: 'noopener' }),
        document.createTextNode(' for more information.')
      );
      var $error = el('p', 'error').attr('role', 'alert');
      $form.append($send, $note, $error);

      function fail(message) {
        $error.text(message || 'Unable to submit. Please try again.');
        $send.prop('disabled', false).text(SEND_LABEL);
        pending = false;
      }

      $form.on('submit', function (e) {
        e.preventDefault();
        if (pending) return;
        pending = true;
        $send.prop('disabled', true).text('Sending your request…');
        $error.text('');
        record();
        track('performance_audit_complete');

        if (!cfg.auditEndpoint) {
          fail('The audit submission service is not configured yet. Your answers are still here.');
          return;
        }

        $.ajax({
          url: cfg.auditEndpoint,
          method: 'POST',
          contentType: 'application/json',
          dataType: 'json',
          data: JSON.stringify({
            answers: answers,
            contact: contact,
            attribution: getAttribution(),
            company_fax: $honey.val()
          })
        }).done(function (data) {
          if (!data || !data.ok) return fail(data && data.message);
          track('generate_lead', { lead_type: 'performance_audit', form_name: 'performance_audit_form' });
          var first = $.trim(contact.name).split(/\s+/)[0];
          var $h = el('h2', '', 'Thanks, ' + first + '!').attr('tabindex', -1);
          $root.empty().append(
            el('p', 'eyebrow', 'Request received'),
            $h,
            el('p', '', "Your performance audit request has been received. I'll personally review your responses and be in touch with recommendations tailored to your business."),
            inModal ? btn('Close', 'btn', closeModal) : el('a', 'btn', 'Return to homepage').attr('href', 'index.php')
          );
          $h.trigger('focus');
          pending = false;
          finished = true;
        }).fail(function (xhr) {
          fail(xhr.responseJSON && xhr.responseJSON.message);
        });
      });

      $root.append($form);
    }

    function render(focus) {
      var q = qs[step];
      var id = q[0], title = q[1], options = q[2], description = q[3];

      $root.empty();

      var $meta = el('div', 'progress-meta').append(el('span', '', 'Your performance audit'), el('span', '', (step + 1) + ' of 9'));
      var $bar = el('div', 'progress').attr({
        role: 'progressbar',
        'aria-label': 'Question progress',
        'aria-valuemin': '0',
        'aria-valuemax': '9',
        'aria-valuenow': String(step + 1)
      }).append(el('div').css('width', ((step + 1) / 9 * 100) + '%'));
      var $heading = el('h2', '', title).attr('tabindex', -1);

      $root.append($meta, $bar, $heading);
      if (description) $root.append(el('p', '', step === 7 ? goalText() : description));

      if (options) renderOptions(id, title, options);
      else if (step < 8) renderTextField(id);
      else renderContactForm();

      // Back / Continue / Skip
      var $controls = el('div', 'controls').append(btn('← Back', 'back', function () {
        if (pending) return;
        if (step === 0) { showIntro(); return; }
        step--;
        render(true);
      }));

      if (step === 2) {
        $controls.append(btn('Continue →', 'btn', next).prop('disabled', !(answers[id] || []).length));
      } else if (step === 6 || step === 7) {
        $controls.append(
          el('div').css({ display: 'flex', gap: '18px' }).append(
            btn('Skip', 'skip', function () { answers[id] = ''; next(); }),
            btn('Continue →', 'btn', next)
          )
        );
      }
      $root.append($controls);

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
