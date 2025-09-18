<!-- Empêche la déconnexion -->
<?php
    $preventDecoPHP=false;
?>
<script>
    var preventDecoJS=false;

    // A chaque refresh de la page
    window.addEventListener('beforeunload', function (e) {
        if (!preventDecoJS && !<?php echo json_encode($preventDecoPHP) ?>){
            //navigator.sendBeacon('/deconnexion.php');
            if (!confirm("N'oubliez pas de vous déconnecter !")){
                e.preventDefault();
            }
        }
    });
</script>