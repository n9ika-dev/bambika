/* Форматы текста темы для панели форматирования Gutenberg:
   «Маркер» — золотой штрих под словами (mark.hl),
   «Золотой акцент» — золотая часть заголовка (span.accent-gold),
   «Нет данных» — пунктирная капсула для незаполненных данных заказчика (span.tbd). */
(function (wp) {
  var el = wp.element.createElement;
  var rt = wp.richText;
  var Button = wp.blockEditor.RichTextToolbarButton;

  function register(name, title, tagName, className, icon) {
    rt.registerFormatType(name, {
      title: title,
      tagName: tagName,
      className: className,
      edit: function (props) {
        return el(Button, {
          icon: icon,
          title: title,
          isActive: props.isActive,
          onClick: function () {
            props.onChange(rt.toggleFormat(props.value, { type: name }));
          }
        });
      }
    });
  }

  register('bambika/hl', 'Маркер', 'mark', 'hl', 'admin-customizer');
  register('bambika/accent', 'Золотой акцент', 'span', 'accent-gold', 'star-filled');
  register('bambika/tbd', 'Нет данных (заполнить)', 'span', 'tbd', 'editor-help');
})(window.wp);
