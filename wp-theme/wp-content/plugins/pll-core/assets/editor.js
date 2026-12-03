/* Shows PLL Core blocks in the block editor and Site Editor as live previews from the server. No build step needed. */
(function (wp) {
  var el = wp.element.createElement;
  var ServerSideRender = wp.serverSideRender;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var useSelect = wp.data.useSelect;
  var names = [
    'masthead', 'navbar', 'breadcrumbs', 'lede', 'subpages', 'sidebar', 'page-details',
    'footer', 'home-hero', 'topic-grid', 'glossary', 'search-results'
  ];

  names.forEach(function (n) {
    var name = 'pll/' + n;
    wp.blocks.registerBlockType(name, {
      apiVersion: 3,
      edit: function (props) {
        var postId = useSelect(function (select) {
          var editor = select('core/editor');
          var id = editor && editor.getCurrentPostId ? editor.getCurrentPostId() : null;
          var type = editor && editor.getCurrentPostType ? editor.getCurrentPostType() : null;
          if (props.context && props.context.postId) { return props.context.postId; }
          return type === 'page' && typeof id === 'number' ? id : null;
        }, [props.context]);
        var query = postId ? { post_id: postId } : {};
        return el('div', useBlockProps(),
          el(ServerSideRender, {
            block: name,
            attributes: props.attributes,
            urlQueryArgs: query,
            EmptyResponsePlaceholder: function () {
              return el('p', { className: 'pll-editor-empty' }, wp.i18n.sprintf(
                /* translators: %s: block name */
                wp.i18n.__('%s: nothing to show on this page.', 'pll-core'),
                (wp.blocks.getBlockType(name) || {}).title || name
              ));
            }
          })
        );
      },
      save: function () { return null; }
    });
  });
})(window.wp);
