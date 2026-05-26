const loadBooksBtn = document.getElementById("loadBooksBtn");
const bookSearch = document.getElementById("bookSearch");
const bookResults = document.getElementById("bookResults");
let allBooks = [];

function displayBooks(books) {
  bookResults.innerHTML = "";

  if (books.length === 0) {
    bookResults.innerHTML = '<div class="book-card">No books matched your search.</div>';
    return;
  }

  books.forEach((book) => {
    const div = document.createElement("div");
    div.className = "book-card";
    div.innerHTML = `
      <h3>${book.title}</h3>
      <div class="book-meta">${book.author} • ${book.genre} • ${book.platform}</div>
      <p>${book.description}</p>
    `;
    bookResults.appendChild(div);
  });
}

function filterBooks() {
  const term = bookSearch.value.toLowerCase();
  const filtered = allBooks.filter((book) =>
    book.title.toLowerCase().includes(term) ||
    book.author.toLowerCase().includes(term) ||
    book.genre.toLowerCase().includes(term) ||
    book.platform.toLowerCase().includes(term)
  );
  displayBooks(filtered);
}

function loadBooks() {
  fetch("data/books.xml")
    .then((response) => response.text())
    .then((xmlText) => {
      const parser = new DOMParser();
      const xml = parser.parseFromString(xmlText, "application/xml");
      const books = xml.getElementsByTagName("book");

      allBooks = Array.from(books).map((book) => ({
        title: book.getElementsByTagName("title")[0].textContent,
        author: book.getElementsByTagName("author")[0].textContent,
        genre: book.getElementsByTagName("genre")[0].textContent,
        platform: book.getElementsByTagName("platform")[0].textContent,
        description: book.getElementsByTagName("description")[0].textContent
      }));

      filterBooks();
    })
    .catch(() => {
      bookResults.innerHTML = '<div class="book-card">Error loading XML book data. Make sure the page is running on a web server.</div>';
    });
}

loadBooksBtn.addEventListener("click", loadBooks);
bookSearch.addEventListener("input", filterBooks);
loadBooks();
