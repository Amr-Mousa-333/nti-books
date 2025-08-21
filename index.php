<?php
// index.php
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>library</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .card {
      min-height: 200px;
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">library</a>
    </div>
  </nav>

  <div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3>book</h3>
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBookModal">  +add book</button>
    </div>

    <div id="bookList" class="row g-3">
    </div>
  </div>

  <div class="modal fade" id="addBookModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <form id="addBookForm" class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">add new book  </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">book name  </label>
            <input type="text" name="title" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">writer</label>
            <input type="text" name="author" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label"> data up load </label>
            <input type="date" name="download_date" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">add</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">cancel</button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    async function fetchBooks() {
      const res = await fetch('fetch_books.php');
      const data = await res.json();
      const bookList = document.getElementById('bookList');

      if (data.length === 0) {
        bookList.innerHTML = `<p class="text-muted">  don not hv any book  </p>`;
        return;
      }

      bookList.innerHTML = data.map(book => `
        <div class="col-md-4 d-flex" id="book-${book.id}">
          <div class="card mb-3 flex-fill">
            <div class="card-body">
              <h5 class="card-title">${book.title}</h5>
              <p class="card-text">writer: ${book.author}</p>
              <p class="card-text">date download: ${book.download_date}</p>
              <a href="edit_book.php?id=${book.id}" class="btn btn-warning btn-sm"> updated✏️  </a>
              <button class="btn btn-danger btn-sm" onclick="deleteBook(${book.id})">🗑️ حذف</button>
            </div>
          </div>
        </div>
      `).join('');
    }

    async function deleteBook(id) {
      if (!confirm("u want deleted book?")) return;

      const formData = new FormData();
      formData.append("id", id);

      const res = await fetch('delete_book.php', {
        method: 'POST',
        body: formData
      });

      const result = await res.json();
      if (result.success) {
        document.getElementById(`book-${id}`).remove();
      } else {
        alert(" can not delete ");
      }
    }

    document.getElementById('addBookForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const formData = new FormData(e.target);

      const res = await fetch('add_book.php', {
        method: 'POST',
        body: formData
      });

      const result = await res.json();
      if (result.success) {
        e.target.reset();
        const modal = bootstrap.Modal.getInstance(document.getElementById('addBookModal'));
        modal.hide();
        fetchBooks();
      } else {
        alert(' can not add book  ');
      }
    });

    fetchBooks();
  </script>
</body>
</html>
