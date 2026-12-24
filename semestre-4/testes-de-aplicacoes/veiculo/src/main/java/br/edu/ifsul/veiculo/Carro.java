package br.edu.ifsul.veiculo;

public class Carro {
    private final Motor motor;
    private final SistemaEletrico sistemaEletrico;
    private final SistemaCombustivel combustivel;
    private final Painel painel;
    private final Transmissao transmissao;
    private final Freio freio;
    private final SistemaDirecao direcao;
    private int velocidade;

    public Carro(Motor motor, SistemaEletrico se, SistemaCombustivel sc, Painel p, Transmissao t, Freio f, SistemaDirecao sd) {
        this.motor = motor;
        this.sistemaEletrico = se;
        this.combustivel = sc;
        this.painel = p;
        this.transmissao = t;
        this.freio = f;
        this.direcao = sd;
    }

    public boolean partidaSegura(Porta porta, Banco banco) {
        if (!sistemaEletrico.isFuncional() || combustivel.isCombustivelBaixo() || porta.isAberta() || !banco.isOcupado()) {
            return false;
        }
        sistemaEletrico.ativarPartida();
        motor.ligar();
        painel.setRpm(motor.getRpm());
        direcao.ativar();
        return true;
    }

    public void setVelocidade(int velocidade) {
        this.velocidade = velocidade;
        direcao.ajustarAssistenciaVelocidade(velocidade);
    }

    public int getVelocidade() {
        return velocidade;
    }

    public void saidaEstacionamento() {
        transmissao.desativarFreioEstacionamento();
        freio.soltarPedal();
        painel.ativarLuzRe();
        transmissao.setMarcha(-1);
        painel.setMarchaAtual(transmissao.getMarchaAtual());
    }

    public void ultrapassagemBreve() {
        motor.aumentarRpm(2000);
        transmissao.setMarcha(transmissao.getMarchaAtual() - 1); // Reduz marcha
        painel.setRpm(motor.getRpm());
        painel.setMarchaAtual(transmissao.getMarchaAtual());
    }

    public void frenagemEmCurva() {
        freio.pressionarPedal();
        motor.reduzirRpm(1000);
        painel.setRpm(motor.getRpm());
    }
}