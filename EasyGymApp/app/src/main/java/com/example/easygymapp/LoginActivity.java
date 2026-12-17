package com.example.easygymapp;

import android.content.Intent;
import android.os.Bundle;
import android.widget.Button;
import android.widget.TextView;

import androidx.activity.EdgeToEdge;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowInsetsCompat;

import com.android.volley.Request;
import com.google.android.material.textfield.TextInputEditText;

import org.json.JSONException;
import org.json.JSONObject;

public class LoginActivity extends AppCompatActivity {

    private Prefs prefs;
    private TextInputEditText etUser, etPass;
    private TextView tvError;
    private Button btnLogin;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        prefs = new Prefs(this);

        // ja ha sessao guardada: salta o login
        if (prefs.getToken() != null) {
            startActivity(new Intent(this, MainActivity.class));
            finish();
            return;
        }

        EdgeToEdge.enable(this);
        setContentView(R.layout.activity_login);
        ViewCompat.setOnApplyWindowInsetsListener(findViewById(R.id.loginRoot), (v, insets) -> {
            Insets bars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            v.setPadding(bars.left, bars.top, bars.right, bars.bottom);
            return insets;
        });

        etUser = findViewById(R.id.etUser);
        etPass = findViewById(R.id.etPass);
        tvError = findViewById(R.id.tvError);
        btnLogin = findViewById(R.id.btnLogin);

        btnLogin.setOnClickListener(v -> doLogin());
        findViewById(R.id.btnServerSettings).setOnClickListener(v ->
                startActivity(new Intent(this, SettingsActivity.class)));
    }

    private String text(TextInputEditText field) {
        return field.getText() == null ? "" : field.getText().toString().trim();
    }

    private void doLogin() {
        String user = text(etUser);
        String pass = text(etPass);
        if (user.isEmpty() || pass.isEmpty()) {
            tvError.setText(R.string.login_fill);
            return;
        }

        JSONObject body = new JSONObject();
        try {
            body.put("username", user);
            body.put("password", pass);
        } catch (JSONException e) {
            return;
        }

        tvError.setText("");
        btnLogin.setEnabled(false);
        Api.request(this, Request.Method.POST, "/user/login", body, false,
                response -> onLoginOk(response),
                error -> {
                    btnLogin.setEnabled(true);
                    tvError.setText(Api.errorMessage(this, error));
                });
    }

    private void onLoginOk(String response) {
        try {
            JSONObject json = new JSONObject(response);
            JSONObject userJson = json.getJSONObject("user");
            JSONObject perfil = userJson.optJSONObject("perfil");

            String nome = userJson.getString("username");
            int perfilId = 0;
            if (perfil != null) {
                if (!perfil.isNull("nome")) {
                    nome = perfil.getString("nome");
                }
                perfilId = perfil.optInt("perfil_id", 0);
            }

            prefs.saveSession(json.getString("token"), nome, perfilId);
            startActivity(new Intent(this, MainActivity.class));
            finish();
        } catch (JSONException e) {
            btnLogin.setEnabled(true);
            tvError.setText(R.string.err_response);
        }
    }
}