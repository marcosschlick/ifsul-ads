package matematicaDiscreta;

import java.util.Scanner;

public class exercicio10 {
	public static void main(String[] args) {
		Scanner enter = new Scanner(System.in);
		System.out.print("Digite o número do empregado: ");
		int numero = enter.nextInt();
		System.out.print("Digite o seu ano de nascimento: ");
		int anoNascimento = enter.nextInt();
		System.out.print("Digite o seu ano de ingresso na empresa: ");
		int anoEmpresa = enter.nextInt();

		if (2024 - anoNascimento >= 65 | 2024 - anoEmpresa >= 30
				| (2024 - anoNascimento >= 60 | 2024 - anoEmpresa >= 25)) {
			System.out.println("Funcionário número: " + numero);
			System.out.println("Idade: " + (2024 - anoNascimento));
			System.out.println("Tempo de trabalho: " + (2024 - anoEmpresa));
			System.out.println("Requerer aposentadoria");

		} else {
			System.out.println("Funcionário número: " + numero);
			System.out.println("Idade: " + (2024 - anoNascimento));
			System.out.println("Tempo de trabalho: " + (2024 - anoEmpresa));
			System.out.println("Não requerer");
		}
		enter.close();
	}
}
