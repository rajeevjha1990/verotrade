    </div>
    <!-- Bootstrap JS  -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <!-- Sidebar Toggle Script -->
    <script>
        $(document).ready(() => {
            $("#sidebarToggle").click(() => {
                $("#sidebar").css("width", "250px");

            });
            $(".closebtn").click(() => {
                $("#sidebar").css("width", "0");
            });
                $('.page-loader').fadeOut('slow');          
          
        });
    </script>

</body>

</html>