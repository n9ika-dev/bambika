/* Редактор блока «Калькулятор модели»: предпросмотр с сервера + заголовок результата. Без сборки. */
(function (wp) {
  var el = wp.element.createElement;
  var be = wp.blockEditor;
  var c = wp.components;

  wp.blocks.registerBlockType('bambika/model-calc', {
    edit: function (props) {
      return el(wp.element.Fragment, null,
        el(be.InspectorControls, null,
          el(c.PanelBody, { title: 'Настройки калькулятора' },
            el(c.TextControl, {
              label: 'Заголовок панели результата',
              value: props.attributes.resultTitle,
              __nextHasNoMarginBottom: true,
              onChange: function (v) { props.setAttributes({ resultTitle: v }); }
            })
          )
        ),
        el('div', be.useBlockProps({ className: 'bambika-ssr' }),
          el(wp.serverSideRender, { block: 'bambika/model-calc', attributes: props.attributes })
        )
      );
    },
    save: function () { return null; }
  });
})(window.wp);
