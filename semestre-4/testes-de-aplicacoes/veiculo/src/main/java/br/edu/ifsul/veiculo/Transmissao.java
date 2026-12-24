package br.edu.ifsul.veiculo;

public class Transmissao {
    private int marchaAtual;
    private boolean engateBloqueado;
    private boolean freioEstacionamentoAtivo;

    public void setMarcha(int marcha) {
        if (!engateBloqueado) {
            this.marchaAtual = marcha;
        }
    }

    public int getMarchaAtual() {
        return marchaAtual;
    }

    public void bloquearEngate() {
        this.engateBloqueado = true;
    }

    public void desbloquearEngate() {
        this.engateBloqueado = false;
    }

    public boolean isEngateBloqueado() {
        return engateBloqueado;
    }

    public void ativarFreioEstacionamento() {
        this.freioEstacionamentoAtivo = true;
    }

    public void desativarFreioEstacionamento() {
        this.freioEstacionamentoAtivo = false;
    }

    public boolean isFreioEstacionamentoAtivo() {
        return freioEstacionamentoAtivo;
    }
}