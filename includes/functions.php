<?php
// for the list page, includes basic information only

function getUniversityBasic($dbh) {
    $q = $dbh->prepare("SELECT id, name, type, image FROM universities ORDER BY name");
    $q->execute();
    return $q->fetchAll();
}

// for the detail page, includes every information about the university
function getUniversity($dbh, $id) {
    $q = $dbh->prepare(
        "SELECT id, name, type, address, website, image, established_year, latitude, longitude
         FROM universities WHERE id = ?"
    );
    $q->execute([$id]);
    return $q->fetch();   
}

function getUniversityContacts($dbh, $universityId) {
    $q = $dbh->prepare(
        "SELECT type, value, label FROM university_contact
         WHERE university_id = ? ORDER BY type, label"
    );
    $q->execute([$universityId]);
    return $q->fetchAll();
}

function getColleges($dbh, $universityId) {
    $q = $dbh->prepare(
        "SELECT id, name FROM colleges
         WHERE university_id = ? ORDER BY name"
    );
    $q->execute([$universityId]);
    return $q->fetchAll();
}

function getMajorsByCollege($dbh, $collegeId) {
    $q = $dbh->prepare(
        "SELECT id, name, degree_level, duration_years, study_language, admission_info
         FROM majors
         WHERE college_id = ?
         ORDER BY name"
    );
    $q->execute([$collegeId]);
    return $q->fetchAll();
}
?>