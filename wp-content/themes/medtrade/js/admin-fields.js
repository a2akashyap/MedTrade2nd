/* Medtrade — section editor (repeaters + image pickers) */
(function ($) {
  'use strict';

  var l10n = window.medtradeFields || {};

  // Repeaters: add, remove, drag to reorder
  function initRepeater($rep) {
    var $rows = $rep.children('.mt-repeater__rows');
    $rows.sortable({ handle: '.mt-row__handle', axis: 'y', placeholder: 'mt-row mt-row--placeholder', forcePlaceholderSize: true });
  }

  $('.mt-repeater').each(function () { initRepeater($(this)); });

  $(document).on('click', '.mt-repeater__add', function () {
    var $rep = $(this).closest('.mt-repeater');
    var tpl = $rep.children('.mt-repeater__template').html();
    var uid = 'n' + Date.now() + Math.floor(Math.random() * 1000);
    var $row = $(tpl.replace(/__i__/g, uid));
    $rep.children('.mt-repeater__rows').append($row);
    $row.find('input, textarea, select').filter(':visible').first().trigger('focus');
  });

  $(document).on('click', '.mt-row__remove', function () {
    var $row = $(this).closest('.mt-row');
    var hasValue = $row.find('input[type=text], textarea').filter(function () { return $.trim(this.value) !== ''; }).length > 0;
    if (!hasValue || window.confirm(l10n.confirm || 'Remove this item?')) {
      $row.remove();
    }
  });

  // Image fields: pick from the Media Library (stores the attachment ID)
  $(document).on('click', '.mt-image__pick', function (e) {
    e.preventDefault();
    var $wrap = $(this).closest('.mt-image');
    var frame = wp.media({ title: l10n.chooseImage, button: { text: l10n.useImage }, library: { type: 'image' }, multiple: false });
    frame.on('open', function () {
      var id = parseInt($wrap.find('.mt-image__id').val(), 10);
      if (id) { frame.state().get('selection').add(wp.media.attachment(id)); }
    });
    frame.on('select', function () {
      var att = frame.state().get('selection').first().toJSON();
      var thumb = (att.sizes && att.sizes.medium) ? att.sizes.medium.url : att.url;
      $wrap.find('.mt-image__id').val(att.id);
      $wrap.find('.mt-image__preview').empty().append($('<img alt="">').attr('src', thumb));
      $wrap.addClass('has-image');
    });
    frame.open();
  });

  $(document).on('click', '.mt-image__remove', function (e) {
    e.preventDefault();
    var $wrap = $(this).closest('.mt-image');
    $wrap.find('.mt-image__id').val('');
    $wrap.find('.mt-image__preview').empty();
    $wrap.removeClass('has-image');
  });
})(jQuery);
