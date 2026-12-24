package br.edu.ifsul.veiculo;

public class Porta {
    private boolean aberta;
    private boolean cintoColocado;

    public boolean isAberta() {
        return aberta;
    }

    public void abrir() {
        this.aberta = true;
    }

    public void fechar() {
        this.aberta = false;
    }

    public boolean isCintoColocado() {
        return cintoColocado;
    }

    public void colocarCinto() {
        this.cintoColocado = true;
    }

    public void retirarCinto() {
        this.cintoColocado = false;
    }
}