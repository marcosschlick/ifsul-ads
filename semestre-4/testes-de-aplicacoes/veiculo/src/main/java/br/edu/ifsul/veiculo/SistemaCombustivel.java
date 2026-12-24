package br.edu.ifsul.veiculo;

public class SistemaCombustivel {
    private double nivelCombustivel;
    private final double LIMITE_BAIXO = 10.0;

    public double getNivelCombustivel() {
        return nivelCombustivel;
    }

    public void setNivelCombustivel(double nivel) {
        this.nivelCombustivel = nivel;
    }

    public boolean isCombustivelBaixo() {
        return nivelCombustivel <= LIMITE_BAIXO;
    }
}