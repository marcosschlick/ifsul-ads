package matematicaDiscreta;

import java.util.Scanner;

public class exercicio6 {
	public static void main(String[] args) {
		Scanner enter = new Scanner(System.in);
		System.out.print("Digite o seu ano de nascimento: ");
		double aNascimento = enter.nextDouble();
		System.out.print("Digite o ano atual: ");
		double aAtual = enter.nextDouble();
		double idade = aAtual - aNascimento;
		if (idade < 16) {
			System.out.println("Você não pode votar!");
		} else {
			System.out.println("Você pode votar!");
		}
		enter.close();
	}
}
