</div>

<!-- ================= ADMIN FOOTER ================= -->

<footer class="admin-footer">

    <div class="admin-footer-left">

        <div class="admin-footer-brand">

            <span class="admin-footer-icon">
                <i class="bi bi-cup-hot-fill"></i>
            </span>

            <div>
                <strong>360 Degree Cafe</strong>
                <small>Admin Panel</small>
            </div>

        </div>

        <p>
            Manage your cafe, menu, orders and customers
            from one simple dashboard.
        </p>

    </div>


    <div class="admin-footer-center">

        <span>
            <i class="bi bi-shield-check"></i>
            Secure Admin Area
        </span>

        <span>
            <i class="bi bi-clock"></i>
            Cafe Management
        </span>

    </div>


    <div class="admin-footer-right">

        <span>
            © <?php echo date("Y"); ?>
            <strong>360 Degree Cafe</strong>
        </span>

        <small>
            Made with
            <i class="bi bi-heart-fill"></i>
            for cafe management
        </small>

    </div>

</footer>


<!-- ================= ADMIN FOOTER CSS ================= -->

<style>

.admin-footer {
    margin-top: 35px;
    background: #3f281c;
    border-radius: 16px;
    padding: 23px 26px;
    color: #d8c8ba;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
    box-shadow: 0 8px 25px rgba(55, 32, 19, 0.08);
}


/* =========================
   LEFT
========================= */

.admin-footer-left {
    max-width: 360px;
}

.admin-footer-brand {
    display: flex;
    align-items: center;
    gap: 10px;
}

.admin-footer-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: #c99155;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
}

.admin-footer-brand strong {
    display: block;
    color: #fff;
    font-family: 'DM Serif Display', serif;
    font-size: 17px;
}

.admin-footer-brand small {
    display: block;
    color: #bba696;
    font-size: 9px;
    letter-spacing: 1px;
    text-transform: uppercase;
    margin-top: 1px;
}

.admin-footer-left p {
    color: #a99586;
    font-size: 10px;
    line-height: 1.6;
    margin: 10px 0 0;
}


/* =========================
   CENTER
========================= */

.admin-footer-center {
    display: flex;
    align-items: center;
    gap: 18px;
}

.admin-footer-center span {
    display: flex;
    align-items: center;
    gap: 6px;
    color: #c7b5a5;
    font-size: 10px;
}

.admin-footer-center i {
    color: #d39a57;
    font-size: 13px;
}


/* =========================
   RIGHT
========================= */

.admin-footer-right {
    text-align: right;
}

.admin-footer-right span {
    display: block;
    color: #c8b7a8;
    font-size: 10px;
}

.admin-footer-right span strong {
    color: #e1aa69;
}

.admin-footer-right small {
    display: block;
    color: #9f8b7b;
    font-size: 9px;
    margin-top: 6px;
}

.admin-footer-right small i {
    color: #c99155;
    margin: 0 3px;
}


/* =========================
   RESPONSIVE
========================= */

@media (max-width: 900px) {

    .admin-footer {
        flex-direction: column;
        align-items: flex-start;
    }

    .admin-footer-center {
        flex-wrap: wrap;
    }

    .admin-footer-right {
        text-align: left;
    }

}


@media (max-width: 576px) {

    .admin-footer {
        padding: 20px;
        gap: 18px;
    }

    .admin-footer-center {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }

}

</style>


<!-- ================= BOOTSTRAP ================= -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="../assets/js/script.js"></script>


<!-- ================= SIDEBAR SCRIPT ================= -->

<script>

function toggleAdminSidebar() {

    const sidebar = document.getElementById('adminSidebar');

    if (sidebar) {
        sidebar.classList.toggle('show');
    }

}

</script>

</body>

</html>