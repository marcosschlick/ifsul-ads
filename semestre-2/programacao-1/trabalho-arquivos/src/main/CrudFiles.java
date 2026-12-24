package main;
import java.io.IOException;
import java.nio.charset.StandardCharsets;
import java.nio.file.Files;
import java.nio.file.Path;
import java.nio.file.Paths;
import java.nio.file.StandardOpenOption;
import java.util.List;
import java.util.stream.Collectors;

public class CrudFiles {
	private final Path route = Paths.get("src/resources/Accounts.txt");

	public void writeAccount(String account) {
		try {
			Files.createDirectories(route.getParent());

			List<String> lines = Files.exists(route)
					? Files.readAllLines(route, StandardCharsets.UTF_8)
					: List.of();

			String accountNumber = account.split(";")[0].replace("Conta: ", "").trim();

			lines = lines.stream()
					.filter(line -> !line.startsWith("Conta: " + accountNumber))
					.collect(Collectors.toList());

			lines.add(account);
			Files.write(route, lines, StandardCharsets.UTF_8, StandardOpenOption.CREATE,
					StandardOpenOption.TRUNCATE_EXISTING);

			System.out.println("Conta gravada com sucesso: " + route.toAbsolutePath());
		} catch (IOException e) {
			System.err.println("Erro ao gravar a conta: " + e.getMessage());
		}
	}

	public String searchAccount(int numeroConta) {
		try {
			return Files.lines(route, StandardCharsets.UTF_8)
					.filter(line -> line.startsWith("Conta: " + numeroConta))
					.findFirst()
					.orElse("Conta não encontrada.");
		} catch (IOException e) {
			return "Erro ao acessar o arquivo: " + e.getMessage();
		}
	}
	
	public void printAccounts() {
		try {
			List<String> lines = Files.exists(route)
					? Files.readAllLines(route, StandardCharsets.UTF_8)
					: List.of();
			lines.forEach(l -> System.out.println(l));
		} catch (IOException e) {
			System.err.println("Erro ao acessar o arquivo: " + e.getMessage());		}
	}
}
