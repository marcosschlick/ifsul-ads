package matematicaDiscreta;

import java.util.Scanner;

public class exercicio5 {
	public static void main(String[] args) {
		Scanner enter = new Scanner(System.in);
		System.out.print("Digite a primeira nota: ");
		double nota1 = enter.nextDouble();
		System.out.print("Digite a segunda nota: ");
		double nota2 = enter.nextDouble();
		double media = (nota1 + nota2) / 2;

		if (media < 6) {
			System.out.println("Você foi reprovado com média " + media);
		} else {
			System.out.println("Você foi aprovado com média " + media);
		}
		enter.close();
	}
}
