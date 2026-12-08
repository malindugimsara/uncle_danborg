/**
 * Uncle Danborg Tailoring Management Portal - Core Interaction Engine (admin.js)
 * Features:
 * - Floating Animated Toast Notifications
 * - Animated Delete Confirmation Modal & Row Exit Animation
 * - Animated Log Out Confirmation Modal
 * - Mobile Off-canvas Navigation Drawer & Backdrop
 * - URL Query Message Auto-Detection & Sanitization
 */

(function () {
    'use strict';

    // -------------------------------------------------------------------------
    // 1. Toast Notification System
    // -------------------------------------------------------------------------
    function getToastContainer() {
        let container = document.getElementById('adminToastContainer');
        if (!container) {
            container = document.createElement('div');
            container.id = 'adminToastContainer';
            container.className = 'admin-toast-container';
            document.body.appendChild(container);
        }
        return container;
    }

    let lastToastSignature = '';
    let lastToastTimestamp = 0;

    window.showAdminToast = function (type, title, message, duration = 4000) {
        const signature = `${type}|${title}|${message}`;
        const now = Date.now();
        if (signature === lastToastSignature && (now - lastToastTimestamp < 1500)) {
            return;
        }
        lastToastSignature = signature;
        lastToastTimestamp = now;

        const container = getToastContainer();
        const toast = document.createElement('div');
        toast.className = `admin-toast toast-${type}`;

        let iconClass = 'bi bi-check-circle-fill';
        if (type === 'error') iconClass = 'bi bi-exclamation-triangle-fill';
        else if (type === 'warning') iconClass = 'bi bi-exclamation-circle-fill';
        else if (type === 'info') iconClass = 'bi bi-info-circle-fill';

        toast.innerHTML = `
            <div class="toast-icon-wrap">
                <i class="${iconClass}"></i>
            </div>
            <div class="toast-content">
                <h5 class="toast-title">${title}</h5>
                <p class="toast-message">${message}</p>
            </div>
            <button type="button" class="toast-close-btn" aria-label="Close notification">&times;</button>
            <div class="toast-progress-bar" style="animation-duration: ${duration}ms;"></div>
        `;

        container.appendChild(toast);

        let dismissTimeout = null;

        function dismissToast() {
            if (toast.classList.contains('hiding')) return;
            toast.classList.add('hiding');
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.parentNode.removeChild(toast);
                }
            }, 320);
        }

        const closeBtn = toast.querySelector('.toast-close-btn');
        if (closeBtn) {
            closeBtn.addEventListener('click', () => {
                if (dismissTimeout) clearTimeout(dismissTimeout);
                dismissToast();
            });
        }

        toast.addEventListener('mouseenter', () => {
            if (dismissTimeout) clearTimeout(dismissTimeout);
            const pBar = toast.querySelector('.toast-progress-bar');
            if (pBar) pBar.style.animationPlayState = 'paused';
        });

        toast.addEventListener('mouseleave', () => {
            const pBar = toast.querySelector('.toast-progress-bar');
            if (pBar) pBar.style.animationPlayState = 'running';
            dismissTimeout = setTimeout(dismissToast, 2000);
        });

        dismissTimeout = setTimeout(dismissToast, duration);
    };

    // Auto-detect message alerts and URL parameters without double-triggering
    function handleFlashMessages() {
        const urlParams = new URLSearchParams(window.location.search);
        const msgParam = urlParams.get('msg');
        let triggered = false;

        if (msgParam) {
            const msgLower = msgParam.toLowerCase();
            const isReviewPage = window.location.pathname.includes('manage_reviews');
            const isGalleryPage = window.location.pathname.includes('manage_gallery');
            const entityTitle = isReviewPage ? 'Review' : (isGalleryPage ? 'Gallery Item' : 'Article');
            const entityLower = isReviewPage ? 'review' : (isGalleryPage ? 'gallery item' : 'article');

            if (msgLower === 'deleted' || msgLower === 'deleted_permanent') {
                window.showAdminToast('error', `${entityTitle} Deleted`, `The ${entityLower} has been removed from the website and list.`);
                triggered = true;
            } else if (msgLower === 'updated') {
                window.showAdminToast('success', `${entityTitle} Updated`, `All ${entityLower} changes have been saved successfully.`);
                triggered = true;
            } else if (msgLower === 'added') {
                window.showAdminToast('success', `${entityTitle} Added`, `New ${entityLower} has been saved and published cleanly.`);
                triggered = true;
            } else if (msgLower === 'published' || msgLower === 'unhidden') {
                window.showAdminToast('success', `${entityTitle} Published (Live)`, `${entityTitle} is now active and visible to all visitors on Uncle Danborg.`);
                triggered = true;
            } else if (msgLower === 'unpublished' || msgLower === 'hidden') {
                window.showAdminToast('info', `${entityTitle} Hidden`, `${entityTitle} has been unpublished and hidden from public view.`);
                triggered = true;
            } else if (msgLower === 'trashed') {
                window.showAdminToast('warning', 'Moved to Trash', `${entityTitle} moved to Trash tab.`);
                triggered = true;
            } else if (msgLower === 'restored') {
                window.showAdminToast('success', `${entityTitle} Restored`, `${entityTitle} restored to active list successfully.`);
                triggered = true;
            }

            if (triggered) {
                urlParams.delete('msg');
                const cleanQuery = urlParams.toString();
                const cleanUrl = window.location.pathname + (cleanQuery ? '?' + cleanQuery : '');
                window.history.replaceState({}, document.title, cleanUrl);

                document.querySelectorAll('.alert').forEach(alertEl => {
                    alertEl.style.display = 'none';
                    alertEl.remove();
                });
                return;
            }
        }

        const serverAlerts = document.querySelectorAll('.alert:not([data-toasted="true"])');
        let alertTriggered = false;
        serverAlerts.forEach(alertEl => {
            alertEl.dataset.toasted = 'true';
            alertEl.style.display = 'none';
            const text = alertEl.textContent.trim();
            if (text && !alertTriggered) {
                const isError = alertEl.classList.contains('alert-danger');
                const isWarning = alertEl.classList.contains('alert-warning');
                const isInfo = alertEl.classList.contains('alert-info');

                let type = 'success';
                let title = 'Action Completed';
                if (isError) {
                    type = 'error';
                    title = 'Notice';
                } else if (isWarning) {
                    type = 'warning';
                    title = 'Warning';
                } else if (isInfo) {
                    type = 'info';
                    title = 'Information';
                }

                window.showAdminToast(type, title, text);
                alertTriggered = true;
            }
        });
    }

    // -------------------------------------------------------------------------
    // 2. Animated Delete Confirmation Modal & Row Exit Animation
    // -------------------------------------------------------------------------
    let modalOverlay = null;
    let pendingDeleteUrl = null;
    let pendingTargetRow = null;
    let isDeleting = false;

    function buildDeleteModal() {
        modalOverlay = document.getElementById('adminDeleteModalOverlay');
        if (modalOverlay) return modalOverlay;

        modalOverlay = document.createElement('div');
        modalOverlay.className = 'admin-modal-overlay';
        modalOverlay.id = 'adminDeleteModalOverlay';
        modalOverlay.innerHTML = `
            <div class="admin-modal-card">
                <div class="modal-warning-icon">
                    <i class="bi bi-trash3-fill"></i>
                </div>
                <h4 class="modal-title-text">Confirm Deletion</h4>
                <p class="modal-desc-text" id="adminDeleteModalDesc">
                    Are you sure you want to delete this record? This action cannot be undone.
                </p>
                <div class="modal-btn-row">
                    <button type="button" class="btn-modal-cancel" id="adminDeleteCancelBtn">Cancel</button>
                    <button type="button" class="btn-modal-delete" id="adminDeleteConfirmBtn">
                        <i class="bi bi-trash3-fill me-1"></i> Yes, Delete
                    </button>
                </div>
            </div>
        `;
        document.body.appendChild(modalOverlay);

        const cancelBtn = modalOverlay.querySelector('#adminDeleteCancelBtn');
        const confirmBtn = modalOverlay.querySelector('#adminDeleteConfirmBtn');

        function closeModal() {
            if (isDeleting) return;
            modalOverlay.classList.remove('active');
            pendingDeleteUrl = null;
            pendingTargetRow = null;
        }

        cancelBtn.addEventListener('click', closeModal);
        modalOverlay.addEventListener('click', (e) => {
            if (e.target === modalOverlay) closeModal();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modalOverlay.classList.contains('active')) {
                closeModal();
            }
        });

        confirmBtn.addEventListener('click', () => {
            if (!pendingDeleteUrl || isDeleting) {
                closeModal();
                return;
            }

            isDeleting = true;
            confirmBtn.disabled = true;
            confirmBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Deleting...';

            const targetUrl = pendingDeleteUrl;
            const targetRow = pendingTargetRow;

            if (targetRow && targetRow.tagName === 'TR') {
                targetRow.classList.add('row-deleting');
            }

            setTimeout(() => {
                window.location.href = targetUrl;
            }, 300);
        });

        return modalOverlay;
    }

    function openDeleteModal(url, itemName, rowElement) {
        buildDeleteModal();
        isDeleting = false;
        pendingDeleteUrl = url;
        pendingTargetRow = rowElement;

        const isForce = url.includes('force_delete=');
        const confirmBtn = modalOverlay.querySelector('#adminDeleteConfirmBtn');
        const descEl = document.getElementById('adminDeleteModalDesc');
        const titleEl = modalOverlay.querySelector('.modal-title-text');

        if (confirmBtn) {
            confirmBtn.disabled = false;
            confirmBtn.innerHTML = isForce
                ? '<i class="bi bi-exclamation-triangle-fill me-1"></i> Permanently Delete'
                : '<i class="bi bi-trash3-fill me-1"></i> Yes, Delete';
        }

        if (titleEl) {
            titleEl.textContent = isForce ? 'Permanently Delete Record' : 'Confirm Record Deletion';
        }

        if (descEl) {
            if (isForce) {
                descEl.innerHTML = `Are you sure you want to permanently delete ${itemName ? `<strong>${itemName}</strong>` : 'this record'}?<br><span class="text-danger fw-semibold"><i class="bi bi-exclamation-triangle-fill me-1"></i> This action is permanent and cannot be recovered.</span>`;
            } else {
                descEl.innerHTML = `Are you sure you want to delete ${itemName ? `<strong>${itemName}</strong>` : 'this record'}?<br><span class="text-muted"><i class="bi bi-info-circle-fill me-1 text-warning"></i> This will remove it from the website and admin list.</span>`;
            }
        }

        modalOverlay.classList.add('active');
    }

    function initDeleteInterceptors() {
        document.addEventListener('click', function (e) {
            const deleteBtn = e.target.closest('.btn-action-delete, .btn-action-force-delete, .btn-delete-confirm, a[href*="delete="], a[href*="force_delete="]');
            if (!deleteBtn) return;

            const hrefAttr = deleteBtn.getAttribute('href') || '';
            if (hrefAttr.includes('logout.php')) return;

            const url = deleteBtn.href || hrefAttr || deleteBtn.dataset.deleteUrl;
            if (!url) return;

            e.preventDefault();
            e.stopPropagation();

            const row = deleteBtn.closest('tr');
            let itemName = deleteBtn.dataset.itemName || '';

            if (!itemName && row) {
                const strongText = row.querySelector('strong');
                if (strongText) {
                    itemName = strongText.textContent.trim();
                }
            }

            openDeleteModal(url, itemName, row);
        }, true);
    }

    // -------------------------------------------------------------------------
    // 3. Animated Log Out Confirmation Modal
    // -------------------------------------------------------------------------
    let logoutOverlay = null;
    let pendingLogoutUrl = null;
    let isLoggingOut = false;

    function buildLogoutModal() {
        logoutOverlay = document.getElementById('adminLogoutModalOverlay');
        if (logoutOverlay) return logoutOverlay;

        logoutOverlay = document.createElement('div');
        logoutOverlay.className = 'admin-modal-overlay';
        logoutOverlay.id = 'adminLogoutModalOverlay';
        logoutOverlay.innerHTML = `
            <div class="admin-modal-card">
                <div class="modal-logout-icon">
                    <i class="bi bi-box-arrow-right"></i>
                </div>
                <h4 class="modal-title-text">Confirm Sign Out</h4>
                <p class="modal-desc-text">
                    Are you sure you want to log out from the <strong>Uncle Danborg Admin Portal</strong>?<br>
                    Your current session will end safely.
                </p>
                <div class="modal-btn-row">
                    <button type="button" class="btn-modal-cancel" id="adminLogoutCancelBtn">Stay Logged In</button>
                    <button type="button" class="btn-modal-logout" id="adminLogoutConfirmBtn">
                        <i class="bi bi-box-arrow-right me-1"></i> Yes, Log Out
                    </button>
                </div>
            </div>
        `;
        document.body.appendChild(logoutOverlay);

        const cancelBtn = logoutOverlay.querySelector('#adminLogoutCancelBtn');
        const confirmBtn = logoutOverlay.querySelector('#adminLogoutConfirmBtn');

        function closeLogoutModal() {
            if (isLoggingOut) return;
            logoutOverlay.classList.remove('active');
            pendingLogoutUrl = null;
        }

        cancelBtn.addEventListener('click', closeLogoutModal);
        logoutOverlay.addEventListener('click', (e) => {
            if (e.target === logoutOverlay) closeLogoutModal();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && logoutOverlay.classList.contains('active')) {
                closeLogoutModal();
            }
        });

        confirmBtn.addEventListener('click', () => {
            if (!pendingLogoutUrl || isLoggingOut) {
                closeLogoutModal();
                return;
            }

            isLoggingOut = true;
            confirmBtn.disabled = true;
            confirmBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Logging Out...';

            const targetUrl = pendingLogoutUrl;
            setTimeout(() => {
                window.location.href = targetUrl;
            }, 250);
        });

        return logoutOverlay;
    }

    function openLogoutModal(url) {
        buildLogoutModal();
        isLoggingOut = false;
        pendingLogoutUrl = url || 'logout.php';

        const confirmBtn = logoutOverlay.querySelector('#adminLogoutConfirmBtn');
        if (confirmBtn) {
            confirmBtn.disabled = false;
            confirmBtn.innerHTML = '<i class="bi bi-box-arrow-right me-1"></i> Yes, Log Out';
        }

        logoutOverlay.classList.add('active');
    }

    function initLogoutInterceptors() {
        // Allow native direct navigation to logout.php for instantaneous, reliable sign-out
    }

    // -------------------------------------------------------------------------
    // 4. Mobile Off-Canvas Sidebar Drawer & Backdrop
    // -------------------------------------------------------------------------
    function initMobileNavigation() {
        let backdrop = document.getElementById('sidebarBackdrop');
        if (!backdrop) {
            backdrop = document.createElement('div');
            backdrop.id = 'sidebarBackdrop';
            backdrop.className = 'sidebar-backdrop';
            document.body.appendChild(backdrop);
        }

        const sidebar = document.querySelector('.sidebar');
        const toggleBtn = document.getElementById('mobileSidebarToggle');
        const closeBtn = document.getElementById('sidebarCloseBtn');

        function openSidebar() {
            if (sidebar) sidebar.classList.add('show');
            if (backdrop) backdrop.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeSidebar() {
            if (sidebar) sidebar.classList.remove('show');
            if (backdrop) backdrop.classList.remove('active');
            document.body.style.overflow = '';
        }

        if (toggleBtn) {
            toggleBtn.addEventListener('click', function (e) {
                e.preventDefault();
                openSidebar();
            });
        }

        if (closeBtn) {
            closeBtn.addEventListener('click', function (e) {
                e.preventDefault();
                closeSidebar();
            });
        }

        backdrop.addEventListener('click', closeSidebar);

        window.addEventListener('resize', function () {
            if (window.innerWidth >= 992) {
                closeSidebar();
            }
        });
    }

    // -------------------------------------------------------------------------
    // 5. Universal AJAX Publish / Hide Status Toggle Interceptor
    // -------------------------------------------------------------------------
    function initStatusToggleInterceptors() {
        document.addEventListener('click', function (e) {
            const toggleBtn = e.target.closest('a[href*="toggle_publish="], .btn-action-hide, .btn-action-publish, a.badge-published, a.badge-hidden');
            if (!toggleBtn) return;

            const href = toggleBtn.getAttribute('href');
            if (!href || href === '#' || href.startsWith('javascript:')) return;

            e.preventDefault();
            e.stopPropagation();

            const iconEl = toggleBtn.querySelector('i');
            const originalIconClass = iconEl ? iconEl.className : '';
            const row = toggleBtn.closest('tr');

            if (iconEl) iconEl.className = 'spinner-border spinner-border-sm';
            toggleBtn.style.pointerEvents = 'none';

            const urlObj = new URL(href, window.location.href);
            urlObj.searchParams.set('ajax', '1');

            fetch(urlObj.toString(), {
                method: 'GET',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
                .then(res => {
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    return res.json();
                })
                .then(data => {
                    toggleBtn.style.pointerEvents = '';
                    if (data.status === 'success') {
                        const newStatus = parseInt(data.new_status, 10);

                        if (row) {
                            // 1. Update Badge Element
                            const badge = row.querySelector('.badge-published, .badge-hidden');
                            if (badge) {
                                const activeText = badge.getAttribute('data-active-text') || 'Published';
                                const inactiveText = badge.getAttribute('data-inactive-text') || 'Hidden';
                                const isLink = badge.tagName === 'A';
                                
                                if (newStatus === 1) {
                                    badge.className = 'badge-published' + (isLink ? ' text-decoration-none' : '');
                                    badge.innerHTML = `<i class="bi bi-eye-fill me-1"></i> ${activeText}`;
                                    badge.title = 'Click to Hide';
                                } else {
                                    badge.className = 'badge-hidden' + (isLink ? ' text-decoration-none' : '');
                                    badge.innerHTML = `<i class="bi bi-eye-slash-fill me-1"></i> ${inactiveText}`;
                                    badge.title = 'Click to Show';
                                }

                                badge.classList.remove('status-updated-flash');
                                void badge.offsetWidth;
                                badge.classList.add('status-updated-flash');

                                if (isLink && badge.href) {
                                    try {
                                        const bUrl = new URL(badge.href, window.location.href);
                                        bUrl.searchParams.set('toggle_publish', newStatus);
                                        bUrl.searchParams.delete('ajax');
                                        badge.setAttribute('href', bUrl.pathname + bUrl.search);
                                    } catch (err) {}
                                }
                            }

                            // 2. Update Action Icon Button
                            const actionBtn = row.querySelector('.btn-action-hide, .btn-action-publish, a.btn-action[href*="toggle_publish="]');
                            if (actionBtn) {
                                const aIcon = actionBtn.querySelector('i');
                                if (newStatus === 1) {
                                    actionBtn.className = 'btn-action btn-action-hide';
                                    actionBtn.title = 'Hide';
                                    if (aIcon) aIcon.className = 'bi bi-eye-slash';
                                } else {
                                    actionBtn.className = 'btn-action btn-action-publish';
                                    actionBtn.title = 'Show / Publish';
                                    if (aIcon) aIcon.className = 'bi bi-eye';
                                }
                                if (actionBtn.href) {
                                    try {
                                        const aUrl = new URL(actionBtn.href, window.location.href);
                                        aUrl.searchParams.set('toggle_publish', newStatus);
                                        aUrl.searchParams.delete('ajax');
                                        actionBtn.setAttribute('href', aUrl.pathname + aUrl.search);
                                    } catch (err) {}
                                }
                            }
                        } else {
                            if (iconEl) iconEl.className = originalIconClass;
                        }

                        if (window.showAdminToast) {
                            const isUnhide = (newStatus === 1);
                            const entityName = window.location.pathname.includes('manage_reviews')
                                ? 'Review'
                                : (window.location.pathname.includes('manage_gallery') ? 'Gallery Item' : 'Article');
                            const titleText = isUnhide ? `${entityName} Published (Live)` : `${entityName} Hidden`;
                            const msgText = isUnhide
                                ? `${entityName} is now visible live to all visitors on Uncle Danborg.`
                                : `${entityName} is now unpublished and hidden from public view.`;
                            window.showAdminToast(isUnhide ? 'success' : 'info', titleText, msgText);
                        }
                    } else {
                        if (iconEl) iconEl.className = originalIconClass;
                        if (window.showAdminToast) {
                            window.showAdminToast('error', 'Status Update Failed', data.message || 'Database error occurred.');
                        }
                    }
                })
                .catch(err => {
                    toggleBtn.style.pointerEvents = '';
                    if (iconEl) iconEl.className = originalIconClass;
                    console.error('AJAX Status Toggle failed:', err);
                    if (window.showAdminToast) {
                        window.showAdminToast('error', 'Network Error', 'Could not complete status toggle.');
                    }
                });
        }, true);
    }

    // -------------------------------------------------------------------------
    // 7. Universal Scroll Position Preservation System
    // -------------------------------------------------------------------------
    function initScrollPreservation() {
        const pageKey = 'admin_scroll_' + window.location.pathname;

        const savedScrollY = sessionStorage.getItem(pageKey);
        if (savedScrollY !== null) {
            const targetY = parseInt(savedScrollY, 10);
            if (!isNaN(targetY) && targetY > 0) {
                window.scrollTo({ top: targetY, behavior: 'instant' });
                setTimeout(() => {
                    window.scrollTo({ top: targetY, behavior: 'instant' });
                }, 60);
                setTimeout(() => {
                    window.scrollTo({ top: targetY, behavior: 'instant' });
                }, 200);
            }
            sessionStorage.removeItem(pageKey);
        }

        window.addEventListener('beforeunload', () => {
            sessionStorage.setItem(pageKey, window.scrollY);
        });

        document.addEventListener('submit', () => {
            sessionStorage.setItem(pageKey, window.scrollY);
        }, true);

        document.addEventListener('click', (e) => {
            const navLink = e.target.closest('.sidebar-nav a, .sidebar-brand');
            if (navLink) {
                const href = navLink.getAttribute('href');
                if (href && !href.startsWith('#') && !href.startsWith('javascript:')) {
                    try {
                        const targetUrl = new URL(href, window.location.href);
                        sessionStorage.removeItem('admin_scroll_' + targetUrl.pathname);
                    } catch (err) { }
                }
            }
        });
    }

    // -------------------------------------------------------------------------
    // Initialize
    // -------------------------------------------------------------------------
    let isInitialized = false;
    function init() {
        if (isInitialized) return;
        isInitialized = true;

        handleFlashMessages();
        initDeleteInterceptors();
        initLogoutInterceptors();
        initMobileNavigation();
        initStatusToggleInterceptors();
        initScrollPreservation();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();