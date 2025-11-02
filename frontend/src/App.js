import "./App.css";
import React, { useEffect, useState } from "react";

function App() {
  const [articles, setArticles] = useState([]);
  const [newArticle, setNewArticle] = useState({ title: "", excerpt: "" });
  const [editingArticle, setEditingArticle] = useState(null);

  const fetchArticles = () => {
    fetch("http://localhost/fullstack-content-app-backend/getArticles.php")
      .then((res) => res.json())
      .then((data) => setArticles(data))
      .catch((err) => console.error("Error fetching:", err));
  };

  useEffect(() => {
    fetchArticles();
  }, []);

  // 📝 Add Article
  const handleAdd = () => {
    if (!newArticle.title.trim() || !newArticle.excerpt.trim()) {
      alert("Please fill both fields before adding.");
      return;
    }

    fetch("http://localhost/fullstack-content-app-backend/addArticle.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(newArticle),
    })
      .then(() => {
        setNewArticle({ title: "", excerpt: "" });
        fetchArticles();
      })
      .catch((err) => console.error("Add error:", err));
  };

  // ✏️ Edit Article
  const handleEdit = (article) => {
    setEditingArticle(article);
    window.scrollTo({ top: 0, behavior: "smooth" });
  };

  const handleUpdate = () => {
    fetch("http://localhost/fullstack-content-app-backend/updateArticle.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(editingArticle),
    }).then(() => {
      setEditingArticle(null);
      fetchArticles();
    });
  };

  // ❌ Delete Article
  const handleDelete = (id) => {
    if (window.confirm("Are you sure you want to delete this article?")) {
      fetch("http://localhost/fullstack-content-app-backend/deleteArticle.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ id }),
      }).then(() => fetchArticles());
    }
  };

  return (
    <div style={{ padding: "20px", backgroundColor: "#f8f9fa", minHeight: "100vh" }}>
      <h1 style={{ fontSize: "2rem", fontWeight: "bold", marginBottom: "20px" }}>
        Fullstack CRUD App (React + PHP + MySQL)
      </h1>

      {/* Add Article Form */}
      <div className="add-form">
        <input
          type="text"
          placeholder="Title"
          value={newArticle.title}
          onChange={(e) => setNewArticle({ ...newArticle, title: e.target.value })}
        />
        <input
          type="text"
          placeholder="Excerpt"
          value={newArticle.excerpt}
          onChange={(e) => setNewArticle({ ...newArticle, excerpt: e.target.value })}
        />
        <button onClick={handleAdd}>Add Article</button>
      </div>

      {/* Edit Form */}
      {editingArticle && (
        <div className="edit-box">
          <h3>Editing: {editingArticle.title}</h3>
          <input
            type="text"
            value={editingArticle.title}
            onChange={(e) =>
              setEditingArticle({ ...editingArticle, title: e.target.value })
            }
          />
          <input
            type="text"
            value={editingArticle.excerpt}
            onChange={(e) =>
              setEditingArticle({ ...editingArticle, excerpt: e.target.value })
            }
          />
          <button onClick={handleUpdate}>Update</button>
        </div>
      )}

      {/* Articles List */}
      <div className="article-grid">
        {articles.map((article) => (
          <div key={article.id} className="article-card">
            <h3>{article.title}</h3>
            <p>{article.excerpt}</p>
            <div className="btn-group">
              <button className="edit-btn" onClick={() => handleEdit(article)}>Edit</button>
              <button className="delete-btn" onClick={() => handleDelete(article.id)}>Delete</button>
            </div>
          </div>
        ))}
      </div>
    </div>
  );
}

export default App;
