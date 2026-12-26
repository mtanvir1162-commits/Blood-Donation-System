<?php
class mydb
{
    private $conn;

    function __construct()
    {
        $this->conn = new mysqli("localhost", "root", "", "blooddonation");
    }

    private function run($sql, $data = [])
    {
        return $this->conn->execute_query($sql, $data);
    }

    // Users
    function insertUser($data)
    {
        $cols = implode(",", array_keys($data));
        $marks = implode(",", array_fill(0, count($data), "?"));
        return $this->run("INSERT INTO users ($cols) VALUES ($marks)", array_values($data));
    }
    function getUserByEmail($email)
    {
        return $this->run("SELECT * FROM users WHERE email=?", [$email])->fetch_assoc();
    }
    function getUser($id)
    {
        return $this->run("SELECT * FROM users WHERE id=?", [$id])->fetch_assoc();
    }
    function countRole($role)
    {
        return $this->run("SELECT COUNT(*) AS total FROM users WHERE role=?", [$role])->fetch_assoc()["total"];
    }
    function updateUser($id, $name, $phone, $address)
    {
        return $this->run("UPDATE users SET name=?, phone=?, address=? WHERE id=?", [$name, $phone, $address, $id]);
    }
    function updatePassword($id, $hash)
    {
        return $this->run("UPDATE users SET password=? WHERE id=?", [$hash, $id]);
    }
    function deleteUser($id)
    {
        return $this->run("DELETE FROM users WHERE id=?", [$id]);
    }
    function approveAdmin($id)
    {
        return $this->run("UPDATE users SET status='Approved' WHERE id=? AND role='Admin'", [$id]);
    }
    function searchUsers($name)
    {
        return $this->run("SELECT id,name,email,role,status FROM users WHERE name LIKE ?", ["%$name%"])->fetch_all(MYSQLI_ASSOC);
    }

    function updatePhoto($id, $photo)
    {
        return $this->run("UPDATE users SET photo=? WHERE id=?", [$photo, $id]);
    }

    // Donor
    function searchDonors($group)
    {
        return $this->run("SELECT id,name,blood_group,address FROM users
            WHERE role='Donor' AND available='Yes' AND blood_group=?", [$group])->fetch_all(MYSQLI_ASSOC);
    }
    function setAvailability($id, $available, $last)
    {
        return $this->run("UPDATE users SET available=?, last_donation=? WHERE id=?", [$available, $last, $id]);
    }

    // Requests
    function addRequest($seeker, $donor, $bags, $date, $note)
    {
        return $this->run("INSERT INTO requests (seeker_id,donor_id,bags,need_date,note) VALUES (?,?,?,?,?)",
            [$seeker, $donor, $bags, $date, $note]);
    }
    function getRequests($column = "", $id = 0)
    {
        $sql = "SELECT r.*, s.name AS seeker, s.phone AS seeker_phone, d.name AS donor, d.phone AS donor_phone
            FROM requests r JOIN users s ON s.id=r.seeker_id JOIN users d ON d.id=r.donor_id";
        if ($column == "seeker_id" || $column == "donor_id") {
            return $this->run("$sql WHERE r.$column=?", [$id]);
        }
        return $this->run($sql);
    }
    function updateRequest($id, $seeker, $bags, $date)
    {
        return $this->run("UPDATE requests SET bags=?, need_date=? WHERE id=? AND seeker_id=? AND status='Pending'",
            [$bags, $date, $id, $seeker]);
    }
    function deleteRequest($id, $seeker)
    {
        return $this->run("DELETE FROM requests WHERE id=? AND seeker_id=? AND status='Pending'", [$id, $seeker]);
    }
    function answerRequest($id, $donor, $status)
    {
        return $this->run("UPDATE requests SET status=? WHERE id=? AND donor_id=? AND status='Pending'", [$status, $id, $donor]);
    }
    function completeRequest($id)
    {
        return $this->run("UPDATE requests SET status='Completed' WHERE id=? AND status='Accepted'", [$id]);
    }
    function removeRequest($id)
    {
        return $this->run("DELETE FROM requests WHERE id=?", [$id]);
    }
}
