/**
 * Sidebar Resize Handle for Block Editor
 * Adds a draggable resize handle to the right sidebar
 */
(function () {
   'use strict';

   function initResize() {
      var sidebar = document.querySelector('.interface-complementary-area__fill');
      if (!sidebar || document.querySelector('.sidebar-resize-handle')) return;

      var handle = document.createElement('div');
      handle.className = 'sidebar-resize-handle';

      sidebar.insertBefore(handle, sidebar.firstChild);

      var isResizing = false;
      var startX = 0;
      var startWidth = 0;

      handle.addEventListener('mousedown', function (e) {
         isResizing = true;
         startX = e.clientX;
         startWidth = parseInt(sidebar.style.width) || 280;
         document.body.style.cursor = 'col-resize';
         document.body.style.userSelect = 'none';
         e.preventDefault();
         e.stopPropagation();
      });

      document.addEventListener('mousemove', function (e) {
         if (!isResizing) return;
         var diff = startX - e.clientX;
         var newWidth = Math.max(220, Math.min(700, startWidth + diff));
         sidebar.style.width = newWidth + 'px';
         // Also update the inner sidebar panel
         var inner = sidebar.querySelector('.editor-sidebar');
         if (inner) inner.style.width = newWidth + 'px';
      });

      document.addEventListener('mouseup', function () {
         if (isResizing) {
            isResizing = false;
            document.body.style.cursor = '';
            document.body.style.userSelect = '';
         }
      });
   }

   // Try immediately
   initResize();

   // Poll since ACF block editor loads async
   var attempts = 0;
   var interval = setInterval(function () {
      attempts++;
      if (attempts > 80) { clearInterval(interval); return; }
      if (document.querySelector('.interface-complementary-area__fill')) {
         clearInterval(interval);
         initResize();
      }
   }, 100);

   // Also retry after any AJAX/React re-renders
   document.addEventListener('DOMNodeInserted', function (e) {
      if (e.target && e.target.querySelector && e.target.querySelector('.interface-complementary-area__fill')) {
         initResize();
      }
   }, false);

   // Re-run on ACF block load events
   document.addEventListener('acf-load-field-group', initResize);
})();