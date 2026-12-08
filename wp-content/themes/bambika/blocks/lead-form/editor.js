/* Редактор блока «Форма заявки»: предпросмотр с сервера + настройки в боковой панели. Без сборки. */
(function (wp) {
  var el = wp.element.createElement;
  var be = wp.blockEditor;
  var c = wp.components;
  var ServerSideRender = wp.serverSideRender;

  var fields = [
    ['buttonText', 'Текст кнопки', c.TextControl],
    ['successTitle', 'Заголовок после отправки', c.TextControl],
    ['successText', 'Текст после отправки', c.TextareaControl],
    ['source', 'Метка источника (видна в заявке)', c.TextControl]
  ];

  wp.blocks.registerBlockType('bambika/lead-form', {
    edit: function (props) {
      var a = props.attributes;
      return el(wp.element.Fragment, null,
        el(be.InspectorControls, null,
          el(c.PanelBody, { title: 'Настройки формы' },
            fields.map(function (f) {
              return el(f[2], {
                key: f[0],
                label: f[1],
                value: a[f[0]],
                __nextHasNoMarginBottom: true,
                onChange: function (v) { var o = {}; o[f[0]] = v; props.setAttributes(o); }
              });
            })
          )
        ),
        el('div', be.useBlockProps({ className: 'bambika-ssr' }),
          el(ServerSideRender, { block: 'bambika/lead-form', attributes: a })
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);
