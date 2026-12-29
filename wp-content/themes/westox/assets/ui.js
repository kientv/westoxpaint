jQuery(function ($) {
  // Mobile menu toggle & mobile submenu accordion.
  const $burger = $('.wx-burger');
  const $panel = $('#wx-nav-panel');
  $burger.on('click', function () {
    const open = !$panel.hasClass('is-open');
    $panel.toggleClass('is-open', open);
    $burger.attr('aria-expanded', open ? 'true' : 'false');
  });
  $('.wx-menu').on('click', 'li.menu-item-has-children > a', function (e) {
    if (window.matchMedia('(max-width: 960px)').matches) {
      const $li = $(this).parent();
      if (!$li.hasClass('is-open')) {
        e.preventDefault();
        $li.siblings('.is-open').removeClass('is-open');
        $li.addClass('is-open');
      }
    }
  });
  $(document).on('keydown', function (e) {
    if (e.key === 'Escape' && $panel.hasClass('is-open')) {
      $panel.removeClass('is-open');
      $burger.attr('aria-expanded', 'false');
    }
  });

  // Turn variation dropdowns into size boxes.
  $('.variations_form').each(function () {
    const form = $(this), data = form.data('product_variations') || [];
    form.find('.variations select').each(function () {
      const sel = $(this), box = $('<div class="sizes">'), attr = sel.attr('name');
      sel.find('option[value!=""]').each(function () {
        const value = this.value;
        const v = data.find(d => d.attributes[attr] === value);
        $('<button type="button">').text($(this).text()).append(v ? v.price_html : '')
          .on('click', function () { sel.val(value).trigger('change'); box.children().attr('aria-pressed', 'false'); $(this).attr('aria-pressed', 'true'); })
          .appendTo(box);
      });
      sel.hide().after(box);
    });
  });
  $('.wx-buy').on('click', function () {
    const form = $(this).closest('form'), id = form.find('[name=add-to-cart]').val() || form.find('button[name=add-to-cart]').val();
    form.find('.wx-hidden').remove();
    form.append($('<input type="hidden" class="wx-hidden" name="wx_buy" value="1">'));
    if (!form.find('input[name=add-to-cart]').length) form.append($('<input type="hidden" class="wx-hidden" name="add-to-cart">').val(id));
  });
  $('.single_add_to_cart_button').on('click', () => $('[name=wx_buy]').remove());

  // Quantity stepper (- / +) on single product page.
  $('.sp-single form.cart .quantity').each(function () {
    const $q = $(this), $inp = $q.find('input.qty');
    if (!$inp.length || $q.find('.wx-qty-btn').length) return;
    $('<button type="button" class="wx-qty-btn" aria-label="Giảm">−</button>').insertBefore($inp).on('click', function () {
      const min = parseFloat($inp.attr('min')) || 1, cur = parseFloat($inp.val()) || 1;
      if (cur > min) $inp.val(cur - 1).trigger('change');
    });
    $('<button type="button" class="wx-qty-btn" aria-label="Tăng">+</button>').insertAfter($inp).on('click', function () {
      const max = parseFloat($inp.attr('max')) || 9999, cur = parseFloat($inp.val()) || 1;
      if (cur < max) $inp.val(cur + 1).trigger('change');
    });
  });

  // Single product detail tabs switching.
  $('.sections nav').on('click', 'a.sp-tab', function (e) {
    e.preventDefault();
    const $tab = $(this), id = $tab.attr('href'), $wrap = $tab.closest('.sections');
    $wrap.find('a.sp-tab').removeClass('is-active').attr('aria-selected', 'false');
    $tab.addClass('is-active').attr('aria-selected', 'true');
    $wrap.find('.sp-panel').removeClass('is-active');
    $wrap.find(id).addClass('is-active');
  });
});
