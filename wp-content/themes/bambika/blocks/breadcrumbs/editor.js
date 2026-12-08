/* Редактор блока «Хлебные крошки»: предпросмотр с сервера. Без сборки. */
(function (wp) {
  var el = wp.element.createElement;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var ServerSideRender = wp.serverSideRender;

  wp.blocks.registerBlockType('bambika/breadcrumbs', {
    edit: function (props) {
      return el('div', useBlockProps({ className: 'bambika-ssr' }),
        el(ServerSideRender, {
          block: 'bambika/breadcrumbs',
          attributes: props.attributes,
          urlQueryArgs: { post_id: props.context.postId }
        })
      );
    },
    save: function () { return null; }
  });
})(window.wp);
