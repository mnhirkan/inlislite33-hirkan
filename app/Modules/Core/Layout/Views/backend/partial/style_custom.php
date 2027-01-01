<style>
html {
	font-size: 90% !important;
}

.toggle-group label.toggle-off{
	left: 47% !important;
}

.select-wrapper > .select2-container--bootstrap4 { 
    width: auto;
    flex: 1 1 auto;
}

.select-wrapper > .select2-container--bootstrap4 .select2-selection--single {
    height: 100%;
    line-height: inherit;
    padding: 0.5rem 1rem;
}

div.dataTables_wrapper div.dataTables_filter {
  float: none;
  text-align: left;
}

div.dataTables_wrapper div.dataTables_paginate {
  float: none;
  text-align: right;
}

:root {
  --sidebar-width: 300px;
  --min-sidebar-width: -300px;
}

.drawer-open {
	/* width: calc(100% - var(--sidebar-width)) !important; */
	width: 75% !important;
	z-index: 1000 !important;
}

.swal2-container {
    z-index: 2000 !important;
}

.select2-container--default .select2-selection--single{
	padding:6px;
	height: 37px;
	font-size: 1.1em;  
	position: relative;
}

.tox.tox-tinymce.tox-fullscreen {
    z-index: 1050;
    top: 60px!important;
    left: 85px!important;
    width: calc(100% - 90px) !important;
}

@media (max-width: 991.98px) {
  .tox.tox-tinymce.tox-fullscreen {
    left: 0 !important;
    top: 0 !important;
    width: 100% !important;
    height: 100% !important;
  }
}
</style>

<style>
/* Sidebar: closed-sidebar = fully hidden (not 80px) */
.closed-sidebar:not(.sidebar-mobile-open) .app-sidebar {
  width: 0 !important;
  min-width: 0 !important;
  flex: 0 0 0 !important;
  overflow: hidden;
}
.closed-sidebar:not(.sidebar-mobile-open) .app-sidebar:hover {
  width: 0 !important;
  min-width: 0 !important;
  flex: 0 0 0 !important;
}
.closed-sidebar:not(.sidebar-mobile-open) .app-main__outer {
  margin-left: 0 !important;
}
.closed-sidebar:not(.sidebar-mobile-open) .app-sidebar .scrollbar-sidebar {
  display: none;
}

/* Mobile sidebar via sidebar-mobile-open (off-canvas) */
@media (max-width: 991.98px) {
  .closed-sidebar:not(.sidebar-mobile-open) .app-sidebar {
    width: var(--sidebar-width) !important;
    min-width: var(--sidebar-width) !important;
    flex: 0 0 var(--sidebar-width) !important;
    overflow: visible;
  }
  .closed-sidebar:not(.sidebar-mobile-open) .app-sidebar:hover {
    width: var(--sidebar-width) !important;
    min-width: var(--sidebar-width) !important;
    flex: 0 0 var(--sidebar-width) !important;
  }
  .app-main__outer {
    margin-left: 0 !important;
    padding: 15px;
  }
  .app-header__content.header-mobile-open {
    display: flex;
    flex-direction: column;
  }
}

/* ===== RESPONSIVE OVERRIDES ===== */

/* Sidebar overlay */
.sidebar-mobile-overlay {
  display: none;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  z-index: 999;
  background: rgba(0,0,0,0.4);
}

@media (max-width: 991.98px) {
  .sidebar-mobile-open .sidebar-mobile-overlay {
    display: block;
  }

  .app-main__outer {
    min-height: 100vh;
  }

  .app-main .app-main__outer {
    margin-left: 0 !important;
  }

  .app-header__content {
    position: fixed;
    top: 60px;
    left: 0;
    width: 100%;
    z-index: 998;
    background: inherit;
    display: none;
  }

  .app-header__content.header-mobile-open {
    display: flex;
    flex-direction: column;
  }

  .app-header__content .header-user-info {
    flex-wrap: wrap;
  }

  .app-page-title {
    padding: 15px !important;
    margin: -15px -15px 15px !important;
  }

  .app-page-title .page-title-heading {
    font-size: 1.1rem;
  }

  .main-card {
    margin-bottom: 15px;
  }

  .card-body {
    padding: 15px !important;
  }

  div.dataTables_wrapper div.dataTables_filter input {
    width: 180px;
    max-width: 100%;
  }

  div.dataTables_wrapper div.dataTables_paginate {
    text-align: center;
    float: none;
    margin-top: 10px;
  }

  div.dataTables_wrapper div.dataTables_info {
    text-align: center;
    float: none;
  }

  div.dataTables_wrapper .dataTables_length {
    text-align: center;
  }

  .table-responsive-stack .dataTable {
    width: 100% !important;
  }

  .modal-dialog {
    margin: 10px;
  }

  .modal-body {
    padding: 15px;
  }

  select.form-control, input.form-control, textarea.form-control {
    font-size: 16px;
  }

  .btn-group {
    flex-wrap: wrap;
  }
}

@media (max-width: 575.98px) {
  .app-page-title {
    padding: 10px !important;
    margin: -10px -10px 10px !important;
  }

  .card-body {
    padding: 10px !important;
  }

  div.dataTables_wrapper div.dataTables_filter input {
    width: 140px;
  }

  .app-main__outer {
    padding: 10px !important;
  }

  .widget-content .widget-content-wrapper {
    flex-direction: column;
    align-items: flex-start;
  }

  .widget-content .widget-content-left {
    margin-bottom: 8px;
  }
}
</style>

<style>
    .bg-corporate-primary{
        background-color: <?=get_parameter('corporate-primary','#C21B18')?> !important;
    }
    .bg-corporate-primary2{
        background-color: <?=get_parameter('corporate-primary2','#E9583C')?> !important;
    }
    .bg-corporate-secondary{
        background-color: <?=get_parameter('corporate-secondary','#7B0E23')?>  !important;
    }
    .bg-corporate-secondary2{
        background-color: <?=get_parameter('corporate-secondary2','#8D1230')?>  !important;
    }
    
    .app-page-title .page-title-icon {
        padding: 0px;
        width: 50px;
        height: 50px;
    }

    .errors {
        color: red;
    }

    .app-header__logo .logo-src {
        width: 150px;
    }

    i.adminigniter-icon {
        text-align: center;
        width: 34px;
        height: 34px;
        line-height: 34px;
        position: absolute;
        left: 5px;
        top: 50%;
        margin-top: -17px;
        font-size: 1.5rem;
        opacity: .3;
        transition: color .3s;
    }

    i.adminigniter-fa {
        display: inline-block;
        speak: none;
        font-style: normal;
        font-weight: 400;
        font-variant: normal;
        text-transform: none;
        line-height: 1;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    /* Target the specific sidebar menu elements with higher specificity */
.app-sidebar .scrollbar-sidebar .vertical-nav-menu > li > a {
    font-size: 14px !important;
    padding: 12px 15px !important;
    height: auto !important;
    min-height: 45px !important;
    display: flex !important;
    align-items: center !important;
}

/* Target submenu items */
.app-sidebar .scrollbar-sidebar .vertical-nav-menu ul > li > a {
    font-size: 13px !important;
    padding: 10px 15px 10px 40px !important;
}

/* Make icons larger */
.app-sidebar .scrollbar-sidebar .vertical-nav-menu li a i,
.app-sidebar .scrollbar-sidebar .vertical-nav-menu li a .metismenu-icon,
.app-sidebar .scrollbar-sidebar .vertical-nav-menu li a .metismenu-state-icon {
    font-size: 18px !important;
    width: 28px !important;
    height: 28px !important;
    line-height: 28px !important;
    margin-right: 10px !important;
}

/* Increase the overall sidebar width */
.app-sidebar {
    width: 320px !important;
}

.app-sidebar.sidebar-shadow {
    width: 320px !important;
}

/* Adjust the main content area when sidebar is open */
.app-main .app-main__outer {
    margin-left: 320px !important;
}

/* Adjustments for closed sidebar state */
.closed-sidebar .app-main__outer {
    margin-left: 80px !important;
}
</style>