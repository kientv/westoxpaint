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
});
