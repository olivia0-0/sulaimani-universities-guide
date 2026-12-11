<?php
// for the list page, includes basic information only

function getUniversityBasic($dbh) {
    $q = $dbh->prepare("SELECT id, name, type, image FROM universities ORDER BY name");
    $q->execute();
    return $q->fetchAll();
}

// for the detail page, includes every information about the university
function getUniversityALL($dbh, $id) {
    $q = $dbh->prepare(
        "SELECT id, name, type, address, website, image, established_year
         FROM universities WHERE id = ?"
    );
    $q->execute([$id]);
    return $q->fetch();   
}
?>