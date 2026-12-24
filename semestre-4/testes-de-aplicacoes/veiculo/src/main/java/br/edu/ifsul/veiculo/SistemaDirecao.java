package br.edu.ifsul.veiculo;

public class SistemaDirecao {
    private int intensidadeAssistencia;
    private boolean ativa;

    public void setIntensidadeAssistencia(int intensidade) {
        this.intensidadeAssistencia = intensidade;
    }

    public int getIntensidadeAssistencia() {
        return intensidadeAssistencia;
    }

    public boolean isAtiva() {
        return ativa;
    }

    public void ativar() {
        this.ativa = true;
        this.intensidadeAssistencia = 50;
    }

    public void desativar() {
        this.ativa = false;
        this.intensidadeAssistencia = 0;
    }

    public void ajustarAssistenciaVelocidade(int velocidade) {
        if (velocidade < 30) {
            this.intensidadeAssistencia = 100;
        } else {
            this.intensidadeAssistencia = 50;
        }
    }
}