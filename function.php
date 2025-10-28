<?php
$conn = mysqli_connect("localhost", "root", "", "bookreview");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

function query($query)
{
    global $conn;
    $result = mysqli_query($conn, $query); //lemari
    //proses mengambil data dari lemari kita lakukan di funvtion ini
    //siapkan wadah kosong
    $rows = []; //array kosong
    //ketika diambil datanya pakai looping dari lemari result
    //$row=baju yg diambil dari lemari
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row; //setiap ambil baju isimpen di array
    }
    return $rows;
}

//ini buat next prev pagination
function countAllBooks($keyword = '')
{
    global $conn;
    $keyword = mysqli_real_escape_string($conn, $keyword);
    $query = "SELECT COUNT(*) AS total FROM books 
              WHERE title LIKE '%$keyword%' 
                 OR author LIKE '%$keyword%' 
                 OR genre LIKE '%$keyword%'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

//fungsi untuk mengambil data buku dengan pagination dan pencarian
function getBooksPaginated($limit, $offset, $keyword = '')
{
    global $conn;
    $keyword = mysqli_real_escape_string($conn, $keyword);
    $query = "
        SELECT 
            b.id,
            b.title,
            b.author,
            b.genre,
            b.description,
            b.cover_image,
            b.created_at,
            IFNULL(AVG(r.rating), 0) AS avg_rating,
            COUNT(r.id) AS total_reviews
        FROM books b
        LEFT JOIN reviews r ON b.id = r.book_id
        WHERE b.title LIKE '%$keyword%' 
           OR b.author LIKE '%$keyword%' 
           OR b.genre LIKE '%$keyword%'
        GROUP BY b.id
        ORDER BY b.created_at DESC
        LIMIT $limit OFFSET $offset
    ";
    return query($query);
}


function getAllBooks()
{
    $query = "
        SELECT 
            b.id,
            b.title,
            b.author,
            b.genre,
            b.description,
            b.cover_image,
            b.created_at,
            IFNULL(AVG(r.rating), 0) AS avg_rating,
            COUNT(r.id) AS total_reviews
        FROM books b
        LEFT JOIN reviews r ON b.id = r.book_id
        GROUP BY b.id
        ORDER BY b.created_at DESC
    ";
    return query($query);
}

function registrasi($data)
{
    global $conn;
    $username = strtolower(stripslashes($data["username"]));
    $email = strtolower(stripslashes($data["email"]));
    $password = mysqli_real_escape_string($conn, $data["password"]);

    $result = mysqli_query($conn, "SELECT username FROM users WHERE username = '$username'");
    if (mysqli_fetch_assoc($result)) {
        echo "<script>alert('Username sudah terdaftar!');</script>";
        return false;
    }


    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO users (username, email, password, role_id, created_at)
              VALUES ('$username', '$email', '$hashed_password', 2, NOW())";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}


function getAllUsers()
{
    global $conn;
    $query = "SELECT u.id, u.username, u.email, u.role_id, r.role_name 
              FROM users u 
              JOIN roles r ON u.role_id = r.id 
              ORDER BY u.id ASC";
    return query($query);
}

function updateUserRole($user_id, $new_role_id)
{
    global $conn;
    $user_id = intval($user_id);
    $new_role_id = intval($new_role_id);
    return mysqli_query($conn, "UPDATE users SET role_id = $new_role_id WHERE id = $user_id");
}



function getAllBooksAdmin()
{
    global $conn;
    $query = "SELECT * FROM books ORDER BY id DESC";
    return query($query);
}

function getBookById($id)
{
    global $conn;
    $id = intval($id);
    $result = mysqli_query($conn, "SELECT * FROM books WHERE id = $id");
    return mysqli_fetch_assoc($result);
}

function addBook($data)
{
    global $conn;

    $title = htmlspecialchars($data['title']);
    $author = htmlspecialchars($data['author']);
    $genre = htmlspecialchars($data['genre']);
    $description = htmlspecialchars($data['description']);

    // upload gambar
    $cover = upload();
    if (!$cover) {
        return false;
    }

    $query = "INSERT INTO books (title, author, genre, description, cover_image, created_at)
              VALUES ('$title', '$author', '$genre', '$description', '$cover', NOW())";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

function updateBook($data)
{
    global $conn;

    $id = intval($data['id']);
    $title = htmlspecialchars($data['title']);
    $author = htmlspecialchars($data['author']);
    $genre = htmlspecialchars($data['genre']);
    $description = htmlspecialchars($data['description']);
    $oldImage = htmlspecialchars($data['gambarLama']);

    // cek apakah user upload gambar baru
    if ($_FILES['gambar']['error'] === 4) {
        $cover = $oldImage;
    } else {
        $cover = upload();
    }

    $query = "UPDATE books 
              SET title='$title', author='$author', genre='$genre', description='$description', cover_image='$cover'
              WHERE id=$id";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}


function upload()
{
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    // cek apakah tidak ada gambar yang diupload
    if ($error === 4) {
        echo "<script>alert('Pilih gambar terlebih dahulu!');</script>";
        return false;
    }

    // validasi ekstensi
    $ekstensiGambarValid = ['jpg', 'jpeg', 'png', 'webp'];
    $ekstensiGambar = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    if (!in_array($ekstensiGambar, $ekstensiGambarValid)) {
        echo "<script>alert('File yang diupload bukan gambar!');</script>";
        return false;
    }

    // cek ukuran maksimal 1MB
    if ($ukuranFile > 1000000) {
        echo "<script>alert('Ukuran gambar terlalu besar! Maksimal 1MB');</script>";
        return false;
    }

    // generate nama baru biar unik
    $namaFileBaru = uniqid() . '.' . $ekstensiGambar;

    // pindahkan file ke folder img/
    move_uploaded_file($tmpName, 'img/' . $namaFileBaru);

    return $namaFileBaru;
}


function deleteBook($id)
{
    global $conn;
    $id = intval($id);
    mysqli_query($conn, "DELETE FROM books WHERE id = $id");
    return mysqli_affected_rows($conn);
}


// Ambil detail buku berdasarkan ID
function getBookDetail($id) {
    global $conn;
    $id = intval($id);
    $query = "
        SELECT b.*, IFNULL(AVG(r.rating),0) AS avg_rating, COUNT(r.id) AS total_reviews
        FROM books b
        LEFT JOIN reviews r ON b.id = r.book_id
        WHERE b.id = $id
    ";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}

// Ambil semua komentar & rating untuk satu buku
function getBookReviews($book_id) {
    global $conn;
    $book_id = intval($book_id);
    $query = "
        SELECT r.*, u.username 
        FROM reviews r
        JOIN users u ON r.user_id = u.id
        WHERE r.book_id = $book_id
        ORDER BY r.created_at DESC
    ";
    return query($query);
}

// Tambah / ubah review user
function addOrUpdateReview($user_id, $book_id, $rating, $comment) {
    global $conn;
    $user_id = intval($user_id);
    $book_id = intval($book_id);
    $rating = intval($rating);
    $comment = mysqli_real_escape_string($conn, $comment);

    $cek = mysqli_query($conn, "SELECT id FROM reviews WHERE user_id=$user_id AND book_id=$book_id");
    if (mysqli_num_rows($cek) > 0) {
        $data = mysqli_fetch_assoc($cek);
        $id = $data['id'];
        $query = "UPDATE reviews SET rating=$rating, comment='$comment', created_at=NOW() WHERE id=$id";
    } else {
        $query = "INSERT INTO reviews (book_id, user_id, rating, comment, created_at)
                  VALUES ($book_id, $user_id, $rating, '$comment', NOW())";
    }

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

