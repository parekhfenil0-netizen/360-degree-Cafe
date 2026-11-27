        </main>

        <!-- ================= ADMIN FOOTER ================= -->

        <footer class="admin-footer">

            <div class="admin-footer-left">

                <div class="admin-footer-brand">
                    <i class="bi bi-cup-hot-fill"></i>

                    <span>360 Degree Cafe</span>
                </div>

                <p>
                    Cafe Management System
                </p>

            </div>


            <div class="admin-footer-center">

                <span>
                    <i class="bi bi-shield-check"></i>
                    Secure Admin Area
                </span>

                <span>
                    <i class="bi bi-gear-fill"></i>
                    Cafe Management
                </span>

            </div>


            <div class="admin-footer-right">

                <span>
                    © <?php echo date('Y'); ?> 360 Degree Cafe
                </span>

                <span class="footer-heart">
                    Made with <i class="bi bi-heart-fill"></i>
                </span>

            </div>

        </footer>

    </div>

</div>


<!-- ================= ADMIN FOOTER CSS ================= -->

<style>

    .admin-footer {
        background: #2d1d15;
        color: #bfaea2;

        min-height: 78px;

        padding: 17px 30px;

        display: flex;
        align-items: center;
        justify-content: space-between;

        gap: 20px;

        border-top: 1px solid #4b3326;

        flex-shrink: 0;
    }


    /* ================= LEFT ================= */

    .admin-footer-left {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .admin-footer-brand {
        display: flex;
        align-items: center;
        gap: 8px;

        color: #fff;

        font-family: 'DM Serif Display', serif;
        font-size: 17px;
    }

    .admin-footer-brand i {
        color: #c69b6d;
        font-size: 17px;
    }

    .admin-footer-left p {
        margin: 0;
        padding-left: 13px;

        border-left: 1px solid #5a4133;

        color: #907d70;

        font-size: 10px;
    }


    /* ================= CENTER ================= */

    .admin-footer-center {
        display: flex;
        align-items: center;
        gap: 18px;

        font-size: 10px;
        color: #9e8b7e;
    }

    .admin-footer-center span {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .admin-footer-center i {
        color: #c69b6d;
        font-size: 12px;
    }


    /* ================= RIGHT ================= */

    .admin-footer-right {
        display: flex;
        align-items: center;
        gap: 14px;

        font-size: 10px;
        color: #907d70;

        white-space: nowrap;
    }

    .footer-heart i {
        color: #c77b6e;
        margin: 0 3px;
    }


    /* ================= RESPONSIVE ================= */

    @media (max-width: 991px) {

        .admin-footer {
            padding: 18px;
            flex-wrap: wrap;
        }

        .admin-footer-left {
            width: 100%;
        }

        .admin-footer-center {
            order: 3;
            width: 100%;
        }

        .admin-footer-right {
            margin-left: auto;
        }

    }


    @media (max-width: 575px) {

        .admin-footer {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }

        .admin-footer-left {
            flex-direction: column;
            align-items: flex-start;
            gap: 5px;
        }

        .admin-footer-left p {
            border-left: none;
            padding-left: 0;
        }

        .admin-footer-center {
            flex-direction: column;
            align-items: flex-start;
            gap: 7px;
        }

        .admin-footer-right {
            width: 100%;
            margin-left: 0;
            justify-content: space-between;
        }

    }

</style>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
function toggleAdminSidebar() {

    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('adminOverlay');

    if (sidebar) {
        sidebar.classList.toggle('show');
    }

    if (overlay) {
        overlay.classList.toggle('show');
    }
}
</script>

</body>
</html>