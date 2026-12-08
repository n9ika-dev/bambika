/* Редактор блока «Контакт из настроек»: выбор вида контакта и текста ссылки, предпросмотр с сервера. Без сборки. */
(function (wp) {
  var el = wp.element.createElement;
  var be = wp.blockEditor;
  var c = wp.components;
  var ServerSideRender = wp.serverSideRender;

  var kinds = [
    { value: 'phone', label: 'Телефон' },
    { value: 'whatsapp', label: 'WhatsApp' },
    { value: 'telegram', label: 'Telegram-канал' },
    { value: 'email', label: 'Почта для обращений' },
    { value: 'pd_email', label: 'Почта по персональным данным' },
    { value: 'hours', label: 'Часы работы' },
    { value: 'address', label: 'Адрес офиса' }
  ];

  wp.blocks.registerBlockType('bambika/contact', {
    edit: function (props) {
      var a = props.attributes;
      return el(wp.element.Fragment, null,
        el(be.InspectorControls, null,
          el(c.PanelBody, { title: 'Контакт' },
            el(c.SelectControl, {
              label: 'Что показать',
              value: a.kind,
              options: kinds,
              __nextHasNoMarginBottom: true,
              onChange: function (v) { props.setAttributes({ kind: v }); }
            }),
            el(c.TextControl, {
              label: 'Текст ссылки (пусто — само значение)',
              help: 'Значение меняется в «Внешний вид → Настроить → Контакты Bambika».',
              value: a.text,
              __nextHasNoMarginBottom: true,
              onChange: function (v) { props.setAttributes({ text: v }); }
            })
          )
        ),
        el('div', be.useBlockProps({ className: 'bambika-ssr' }),
          el(ServerSideRender, { block: 'bambika/contact', attributes: a })
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);
