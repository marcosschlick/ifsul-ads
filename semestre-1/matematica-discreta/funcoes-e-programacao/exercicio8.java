package matematicaDiscreta;

import java.util.Scanner;

public class exercicio8 {
	public static void main(String[] args) {
		Scanner enter = new Scanner(System.in);
		System.out.print("Digite a idade do primeiro homem: ");
		int homem1 = enter.nextInt();
		System.out.print("Digite a idade do segundo homem: ");
		int homem2 = enter.nextInt();
		System.out.print("Digite a idade da primeira mulher: ");
		int mulher1 = enter.nextInt();
		System.out.print("Digite a idade da segunda mulher: ");
		int mulher2 = enter.nextInt();
		int soma;
		int produto;
		if (homem1 > homem2) {
			if (mulher1 > mulher2) {
				soma = homem1 + mulher2;
				produto = homem2 * mulher1;
			} else {
				soma = homem1 + mulher1;
				produto = homem2 * mulher2;
			}
		} else {
			if (mulher1 > mulher2) {
				soma = homem1 + mulher2;
				produto = homem2 * mulher1;
			} else {
				soma = homem1 + mulher1;
				produto = homem2 * mulher2;
			}
			System.out.println("A soma é " + soma + " e o produto é " + produto);
			enter.close();
		}
	}
}
