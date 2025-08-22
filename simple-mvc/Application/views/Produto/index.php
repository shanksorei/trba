 <div class="container mt-5">
    <h2 class="mb-4">Cadastro de Produto</h2>
    
    <form enctype="multipart/form-data">
      <!-- Categoria -->
      <div class="mb-3">
        <label for="id_categoria" class="form-label">Categoria</label>
        <select class="form-select" id="id_categoria" name="id_categoria" required>
          <option selected disabled>Selecione uma categoria</option>
          <option value="1">Eletrônicos</option>
          <option value="2">Roupas</option>
          <option value="3">Alimentos</option>
          <!-- Substitua pelos dados reais do banco -->
        </select>
      </div>

      <!-- Nome -->
      <div class="mb-3">
        <label for="nome" class="form-label">Nome do Produto</label>
        <input type="text" class="form-control" id="nome" name="nome" placeholder="Digite o nome do produto" required>
      </div>

      <!-- Preço -->
      <div class="mb-3">
        <label for="preco" class="form-label">Preço (R$)</label>
        <input type="number" class="form-control" id="preco" name="preco" step="0.01" placeholder="0.00" required>
      </div>

      <!-- Imagem -->
      <div class="mb-3">
        <label for="imagem" class="form-label">Imagem do Produto</label>
        <input class="form-control" type="file" id="imagem" name="imagem" accept="image/*">
      </div>

      <!-- Quantidade -->
      <div class="mb-3">
        <label for="quantidade" class="form-label">Quantidade</label>
        <input type="number" class="form-control" id="quantidade" name="quantidade" min="0" placeholder="Ex: 10" required>
      </div>

      <!-- Botão -->
      <button type="submit" class="btn btn-primary">Salvar Produto</button>
    </form>
  </div>
