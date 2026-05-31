<?php  
include "./blog_logic.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Update Crypto Investment Post</title>
  <!-- Bootstrap CSS CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<style>
  body {
    padding-top: 0;
    background-color: #f8f9fa;
  }
  .form-container {
    max-width: 800px;
    margin: auto;
    background: white;
    padding: 2rem;
    border-radius: 0.5rem;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
  }
  textarea.form-control {
    min-height: 300px;
    resize: vertical;
    font-family: inherit;
    font-size: 1rem;
    line-height: 1.5;
  }
  .image-input-wrapper {
    margin-bottom: 1rem;
  }
  .remove-img-btn {
    position: absolute;
    top: 0;
    right: 0;
    z-index: 5;
    border-radius: 0 0.25rem 0.25rem 0;
    padding: 0.15rem 0.5rem;
    font-size: 1.1rem;
    cursor: pointer;
    color: #dc3545;
    background: transparent;
    border: none;
    line-height: 1;
  }
</style>
</head>
<body>
  <div class="container">
    <div class="form-container">
      <div class="container py-5">
        <button type="button" class="btn btn-secondary mb-4 d-flex align-items-center" onclick="window.location.href='index.php';">
          <i class="bi bi-arrow-left me-2"></i> Back 
        </button>
        <h1 class="mb-4 text-center">Update Crypto Investment Post</h1>
        <form action="" method="POST" enctype="multipart/form-data" novalidate>
          
          <!-- Image Upload Section -->
          <div class="mb-3">
            <label class="form-label">Featured Images</label>
            <div id="imageInputsContainer">
              <div class="image-input-wrapper position-relative">
                <input type="file" name="images[]" accept="image/*" class="form-control" />
              </div>
            </div>
            <button type="button" id="addImageBtn" class="btn btn-outline-primary btn-sm mt-2">Add Image</button>
          </div>

          <!-- Investment Title -->
          <div class="mb-3">
            <label for="investmentTitle" class="form-label">Investment Title <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="investmentTitle" name="title" placeholder="Enter investment title" required />
            <div class="invalid-feedback">
              Please enter an investment title.
            </div>
          </div>

          <!-- Investment Details -->
          <div class="mb-3">
            <label for="investmentDetails" class="form-label">Investment Details <span class="text-danger">*</span></label>
            <textarea class="form-control" id="investmentDetails" name="content" placeholder="Write your investment details here..." required></textarea>
            <div class="invalid-feedback">
              Please enter the investment details.
            </div>
          </div>

          <!-- Investment Category -->
          <div class="mb-3">
            <label for="investmentCategory" class="form-label">Category</label>
            <select class="form-select" id="investmentCategory" name="category">
              <option value="" selected>Select Category</option>
              <option value="bitcoin">Bitcoin</option>
              <option value="ethereum">Ethereum</option>
              <option value="altcoins">Altcoins</option>
              <option value="decentralized finance">DeFi</option>
              <option value="nft">NFT</option>
              <option value="trading">Trading</option>
            </select>
          </div>

          <!-- Tags -->
          <div class="mb-3">
            <label for="investmentTags" class="form-label">Tags (comma separated)</label>
            <input type="text" class="form-control" id="investmentTags" name="tags" placeholder="e.g. Crypto, Investment, ...," />
          </div>

          <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-lg">Update Post</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Bootstrap JS Bundle CDN (with Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
      // Bootstrap 5 custom validation
      (() => {
        'use strict'
        const forms = document.querySelectorAll('form')
        Array.from(forms).forEach(form => {
          form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
              event.preventDefault()
              event.stopPropagation()
            }
            form.classList.add('was-validated')
          }, false)
        })
      })();

      // Add Image input dynamically
      const addImageBtn = document.getElementById('addImageBtn');
      const imageInputsContainer = document.getElementById('imageInputsContainer');

      addImageBtn.addEventListener('click', () => {
        const wrapper = document.createElement('div');
        wrapper.classList.add('image-input-wrapper', 'position-relative');

        const input = document.createElement('input');
        input.type = 'file';
        input.name = 'images[]';
        input.accept = 'image/*';
        input.className = 'form-control';

        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'remove-img-btn';
        removeBtn.innerHTML = '&times;';
        removeBtn.title = 'Remove this image input';
        removeBtn.onclick = () => {
          wrapper.remove();
        };

        wrapper.appendChild(input);
        wrapper.appendChild(removeBtn);
        imageInputsContainer.appendChild(wrapper);
      });
    </script>
  </body>
</html>
