<form action="actions/processa_cliente.php" method="POST">

<label>Nome</label>
<input type="text" name="nome">

<label>CPF</label>
<input type="text" name="cpf">

<label>Email</label>
<input type="email" name="email">

<label>Idade</label>
<input type="number" name="idade">

<label>Data de nascimento</label>
<input type="date" name="nascimento">

<label>Telefone</label>
<input type="tel" name="telefone">


<label>Sexo</label>


<input type="radio" name="sexo" value="Masculino"> Masculino
<input type="radio" name="sexo" value="Feminino"> Feminino


<br><br>


<label>Estado</label>


<select name="estado">
<option value="SP">SP</option>
<option value="MG">MG</option>
<option value="RJ">RJ</option>
</select>


<br><br>


<label>Observações</label>


<textarea name="obs"></textarea>


<br>


<label>
<input type="checkbox" name="newsletter">
Desejo receber novidades
</label>


<br><br>


<button type="submit">Cadastrar</button>


</form>