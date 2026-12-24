package br.edu.ifsul.veiculo;

public class Pneu {
    private double pressao;
    private final double PRESSAO_MINIMA = 30.0;

    public double getPressao() {
        return pressao;
    }

    public void setPressao(double pressao) {
        this.pressao = pressao;
    }

    public boolean isPressaoBaixa() {
        return pressao < PRESSAO_MINIMA;
    }
}