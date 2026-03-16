const modal = new bootstrap.Modal(document.getElementById('modalMatricula'));

document.querySelectorAll('.btn-matricular').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('cursoId').value = btn.dataset.id;
        document.getElementById('cursoNome').textContent = btn.dataset.nome;
        document.getElementById('modalPreco').textContent = 
            parseFloat(btn.dataset.preco).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        modal.show();
    });
});

document.getElementById('btnConfirmar').addEventListener('click', () => {
    const formData = new FormData();
    formData.append('curso_id', document.getElementById('cursoId').value);
    formData.append('nome', document.getElementById('nomeAluno').value.trim());
    formData.append('email', document.getElementById('emailAluno').value.trim());
    formData.append('telefone', document.getElementById('telefoneAluno').value.trim());

    fetch('salvar_matricula.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        alert(data);
        if (data.includes('sucesso')) {
            modal.hide();
            document.getElementById('formMatricula').reset();
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('❌ Erro ao enviar. Verifique sua conexão.');
    });
});